const puppeteer = require('puppeteer');
const mysql = require('mysql2/promise');
const fetch = require('node-fetch');
const fs = require('fs');
const path = require('path');
require('dotenv').config({ path: path.resolve(__dirname, '../.env') });

const cliArg = process.argv[2];
const types = [];
if (!cliArg || cliArg === '--buy') types.push({ type: 'buy', prefix: 'sale' });
if (!cliArg || cliArg === '--rent') types.push({ type: 'rent', prefix: 'rent' });

const USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/119.0.0.0 Safari/537.36';

// --- Geocoding Function (Integrated) ---
async function geocodeLocation(address) {
  const apiKey = process.env.GOOGLE_MAPS_API_KEY;
  if (!apiKey) {
      console.log('⚠️ GOOGLE_MAPS_API_KEY missing in .env. Skipping geocoding.');
      return null;
  }
  if (!address || address === 'N/A') return null;

  // Append "Malaysia" to ensure accuracy if missing
  const query = address.toLowerCase().includes('malaysia') ? address : `${address}, Malaysia`;
  const url = `https://maps.googleapis.com/maps/api/geocode/json?address=${encodeURIComponent(query)}&key=${apiKey}`;
  
  try {
    const res = await fetch(url);
    const json = await res.json();
    
    if (json.status === 'OK') {
        const loc = json.results[0].geometry.location;
        console.log(`📍 Geocoded: ${address} -> ${loc.lat}, ${loc.lng}`);
        return loc;
    } else {
        console.warn(`⚠️ Geocoding Warning: ${json.status} for "${address}"`);
    }
  } catch (err) {
    console.error(`🌐 Geocoding Network Error: ${err.message}`);
  }
  return null;
}

(async () => {
  const imagesDir = path.join(__dirname, '..', 'public', 'images');
  if (!fs.existsSync(imagesDir)) fs.mkdirSync(imagesDir, { recursive: true });

  const connection = await mysql.createConnection({
    host: '127.0.0.1',
    user: 'root',
    password: '',
    database: 'capstone',
  });

  const browser = await puppeteer.launch({ 
    headless: false, 
    defaultViewport: null, 
    args: ['--start-maximized', `--user-agent=${USER_AGENT}`, '--no-sandbox', '--disable-setuid-sandbox', '--disable-blink-features=AutomationControlled'] 
  });
  
  const page = await browser.newPage();
  const detailPage = await browser.newPage();
  
  await page.setUserAgent(USER_AGENT);
  await detailPage.setUserAgent(USER_AGENT);

  let propertyIndex = 1;

  for (const { type, prefix } of types) {
    console.log(`\n🚀 START SCRAPING: ${type.toUpperCase()}`);
    const baseUrl = `https://www.edgeprop.my/${type}/malaysia/all-residential?page=`;
    const seen = new Set();
    let listingUrls = [];

    // --- PHASE 1: Collect Links ---
    for (let pageNum = 1; pageNum <= 1; pageNum++) {
      try {
        console.log(`📄 Page ${pageNum}: ${baseUrl}${pageNum}`);
        await page.goto(`${baseUrl}${pageNum}`, { waitUntil: 'domcontentloaded', timeout: 60000 });
        await autoScroll(page);

        const urlsOnPage = await page.evaluate((prefix) => {
          return Array.from(document.querySelectorAll('a'))
            .map(a => a.href)
            .filter(href => href.includes(`/listing/${prefix}/`));
        }, prefix === 'sale' ? 'sale' : 'rental');

        for (const href of urlsOnPage) {
          if (!seen.has(href)) {
            seen.add(href);
            listingUrls.push(href);
          }
        }
      } catch (e) {
        console.error(`⚠️ Page load error: ${e.message}`);
      }
      await delay(1000);
    }

    // --- PHASE 2: Scrape Details ---
    for (const url of listingUrls) {
      try {
        console.log(`➡️ Scraping ${propertyIndex}/${listingUrls.length}: ${url}`);
        await detailPage.goto(url, { waitUntil: 'domcontentloaded', timeout: 60000 });
        await delay(1500); 

        // 1. Expand Description
        await clickShowMore(detailPage);

        // 2. Scrape Text Data
        const textData = await detailPage.evaluate(() => {
          const cleanPrice = (str) => (str || '').replace(/[^\d]/g, '') || '0';
          const findText = (keywords) => {
             const all = Array.from(document.querySelectorAll('div, span, p, h1, h2'));
             const match = all.find(el => el.childElementCount === 0 && el.innerText && keywords.some(k => el.innerText.includes(k)));
             return match ? match.innerText.trim() : 'N/A';
          };
          const gridItems = Array.from(document.querySelectorAll('div.flex.flex-col')).map(el => el.innerText.trim());
          const findInGrid = (keywords) => gridItems.find(text => keywords.some(k => text.toLowerCase().includes(k.toLowerCase()))) || 'N/A';

          const agentName = document.querySelector('.Contact-agent-card h2 a')?.innerText.trim() || 'N/A';
          const agentProfile = document.querySelector('.Contact-agent-card img.agent-img')?.src || null;
          const desc = document.querySelector('pre')?.innerText.trim() || 'N/A';
          const phone = (desc.match(/(\+?6?01\d[\d-]{7,9})/) || [])[0] || 'N/A';
          const priceEl = Array.from(document.querySelectorAll('div, span, p')).find(el => el.innerText.trim().startsWith('RM') && el.innerText.length < 20 && !el.innerText.includes('/mo'));

          return {
            title: document.querySelector('h1')?.innerText.trim() || 'N/A',
            price: cleanPrice(priceEl?.innerText), 
            location: document.querySelector('h1')?.nextElementSibling?.innerText.trim() || 'N/A',
            description: desc,
            bedrooms: cleanPrice(findText(['Bed(s)'])),
            bathrooms: cleanPrice(findText(['Bath(s)'])),
            built_up: cleanPrice(findText(['sqft'])),
            land_area: findText(['Land Area']).replace('Land Area', '').trim(),
            listing_id: findText(['Listing ID']).replace('Listing ID -', '').trim(),
            property_type: findInGrid(['Terrace', 'Bungalow', 'Semi-D', 'Apartment', 'Condo']),
            tenure: findInGrid(['Freehold', 'Leasehold']),
            furnishing: findInGrid(['Fully Furnished', 'Partially Furnished', 'Unfurnished']),
            title_type: findInGrid(['Individual', 'Strata', 'Master']),
            unit_type: findInGrid(['Intermediate', 'Corner']),
            agent_name: agentName,
            contact_number: phone,
            agent_profile: agentProfile,
            url: window.location.href,
          };
        });

        // 3. Scrape Images (Passive)
        const imageUrls = await detailPage.evaluate(() => {
            return Array.from(document.querySelectorAll('.image-div img')).map(img => img.src).filter(src => src.startsWith('http'));
        });

        // 4. Data Validation
        if (textData.agent_name === 'N/A' && imageUrls.length === 0) {
            console.log('⚠️ Page blocked or empty, skipping.');
            continue;
        }

        const safeDescription = textData.description.substring(0, 60000);

        const [existing] = await connection.execute(`SELECT id FROM properties WHERE url = ?`, [textData.url]);
        if (existing.length > 0) {
          console.log(`⏩ Skipped duplicate`);
          continue;
        }

        // 5. Download Assets
        const imageFilenames = (await Promise.all(
          imageUrls.slice(0, 10).map((imgUrl, j) => {
            const filename = `property_${propertyIndex}_img${j + 1}.jpg`;
            return downloadImage(imgUrl, filename).then(() => filename).catch(() => null);
          })
        )).filter(Boolean);

        let agentProfileFilename = null;
        if (textData.agent_profile) {
            agentProfileFilename = `agent_${propertyIndex}.jpg`;
            await downloadImage(textData.agent_profile, agentProfileFilename).catch(() => {});
        }

        // 6. GEOCODE (The Integration Part)
        const coords = await geocodeLocation(textData.location);

        // 7. Insert to DB
        const propertyData = {
          user_id: null,
          title: textData.title,
          price: textData.price,
          location: textData.location,
          description: safeDescription,
          property_type: textData.property_type !== 'N/A' ? textData.property_type : 'Residential',
          bedrooms: parseInt(textData.bedrooms) || 0,
          bathrooms: parseInt(textData.bathrooms) || 0,
          built_up: textData.built_up,
          furnishing: textData.furnishing,
          agent_name: textData.agent_name,
          contact_number: formatPhoneNumber(textData.contact_number),
          agent_profile: agentProfileFilename,
          image: imageFilenames[0] || null,
          url: textData.url,
          listing_id: textData.listing_id,
          tenure: textData.tenure,
          land_area: textData.land_area,
          title_type: textData.title_type,
          unit_type: textData.unit_type,
          occupancy: 'N/A',
          facing_direction: 'N/A',
          latitude: coords?.lat || null, // Saved immediately!
          longitude: coords?.lng || null, // Saved immediately!
          listing_type: type === 'buy' ? 'sale' : 'rent',
        };

        const filtered = Object.entries(propertyData).filter(([_, v]) => v !== undefined);
        const columns = filtered.map(([k]) => k).join(', ');
        const placeholders = filtered.map(() => '?').join(', ');
        const values = filtered.map(([_, v]) => v);

        await connection.execute(`INSERT INTO properties (${columns}) VALUES (${placeholders})`, values);

        const [row] = await connection.execute(`SELECT id FROM properties WHERE url = ?`, [textData.url]);
        const propertyId = row[0]?.id;

        if (propertyId && imageFilenames.length > 0) {
          for (const filename of imageFilenames) {
            await connection.execute(`INSERT INTO property_images (property_id, image_path) VALUES (?, ?)`, [propertyId, filename]);
          }
        }

        console.log(`✅ Inserted: ${textData.title}`);
        propertyIndex++;

      } catch (err) {
        console.error(`❌ Error on ${url}: ${err.message}`);
      }
    }
  }

  await detailPage.close();
  await browser.close();
  await connection.end();
})();

// --- Helper Functions ---

async function autoScroll(page) {
  await page.evaluate(async () => {
    await new Promise(resolve => {
      let totalHeight = 0;
      const distance = 300;
      const timer = setInterval(() => {
        window.scrollBy(0, distance);
        totalHeight += distance;
        if (totalHeight >= document.body.scrollHeight) {
          clearInterval(timer);
          resolve();
        }
      }, 150);
    });
  });
}

function delay(ms) { return new Promise(r => setTimeout(r, ms)); }

function formatPhoneNumber(number) {
  if (!number || number === 'N/A') return 'N/A';
  const digits = number.replace(/\D/g, ''); 
  if (digits.startsWith('60')) return digits;
  if (digits.startsWith('0')) return '60' + digits.slice(1); 
  return '60' + digits; 
}

async function downloadImage(url, filename) {
  if (!url) throw new Error('No URL');
  const res = await fetch(url, { headers: { 'User-Agent': USER_AGENT } });
  if (!res.ok) throw new Error(`Fetch failed: ${res.statusText}`);
  const destPath = path.join(__dirname, '..', 'public', 'images', filename);
  const stream = fs.createWriteStream(destPath);
  return new Promise((resolve, reject) => {
    res.body.pipe(stream);
    res.body.on('error', reject);
    stream.on('finish', resolve);
  });
}

async function clickShowMore(page) {
  try {
    const showMoreBtn = await page.evaluateHandle(() => {
      const candidates = Array.from(document.querySelectorAll('span, button, div'));
      return candidates.find(el => {
          const text = el.innerText ? el.innerText.trim().toLowerCase() : '';
          return text === 'show more' || text === 'see more';
      });
    });

    if (showMoreBtn && showMoreBtn.asElement()) {
      await showMoreBtn.evaluate(el => el.scrollIntoView({ block: 'center' }));
      await delay(500); 
      await showMoreBtn.asElement().click();
      await delay(1500); // Critical wait
    }
  } catch (err) {
    console.log('⚠️ Could not click Show More:', err.message);
  }
}