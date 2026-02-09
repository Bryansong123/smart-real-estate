const puppeteer = require('puppeteer-extra');
const StealthPlugin = require('puppeteer-extra-plugin-stealth');
puppeteer.use(StealthPlugin());
const mysql = require('mysql2/promise');
const fetch = require('node-fetch');
const fs = require('fs');
const path = require('path');
require('dotenv').config({ path: path.resolve(__dirname, '../.env') });


const GOOGLE_API_KEY = process.env.GOOGLE_MAPS_API_KEY;

(async () => {
  const conn = await mysql.createConnection({
    host: '127.0.0.1', user: 'root', password: '', database: 'capstone'
  });

  const browser = await puppeteer.launch({
    headless: false,
    defaultViewport: null,
    args: ['--start-maximized']
  });

  const page = await browser.newPage();
  const detail = await browser.newPage();
  const imagesDir = path.join(__dirname, '..', 'public', 'images');
  if (!fs.existsSync(imagesDir)) fs.mkdirSync(imagesDir, { recursive: true });

  await page.goto('https://www.propertyguru.com.my/property-for-sale', { waitUntil: 'networkidle2', timeout: 60000 });

  for (let i = 0; i < 20; i++) {
    const prev = await page.evaluate('document.body.scrollHeight');
    await page.evaluate('window.scrollTo(0, document.body.scrollHeight)');
    await delay(2000);
    const curr = await page.evaluate('document.body.scrollHeight');
    if (curr === prev) break;
  }

  const urls = await page.evaluate(() => {
    return Array.from(document.querySelectorAll('a.listing-card-link'))
      .map(a => a.href)
      .filter(href =>
        href.includes('/property-listing/') &&
        !href.includes('/project/')
      );
  });

  console.log('✅ Listings (excluding projects):', urls.length);
  await page.close();

  let index = 1;
  let propertyIndex = 1;
  const seen = new Set();

  for (const url of urls) {
    if (seen.has(url)) continue;
    seen.add(url);

    try {
      console.log(`➡️ ${index}/${urls.length}`, url);
      await detail.goto(url, { waitUntil: 'domcontentloaded', timeout: 30000 });

      const see = await detail.$('button.meta-table__button');
      if (see) {
        await Promise.all([see.click(), detail.waitForSelector('.property-modal-body-wrapper', { timeout: 5000 })]);
        await delay(500);
      }

      const data = await detail.evaluate(() => {
        const getText = (selector) => document.querySelector(selector)?.innerText.trim() || null;

        const extractMetaDetails = () => {
          const details = {};
          document.querySelectorAll('.property-modal-body-wrapper').forEach((wrapper) => {
            const label = wrapper.querySelector('img')?.getAttribute('alt') || '';
            const value = wrapper.querySelector('.property-modal-body-value')?.innerText.trim() || null;

            if (label.includes('document-with-lines-o') && value?.includes('Completed')) {
              details.completion_year = value.replace('Completed in ', '');
            } else if (label.includes('calendar-time-o') && value?.includes('Listed on')) {
              details.listed_on = value.replace('Listed on ', '');
            } else if (label.includes('auto-size-o')) {
              details.psf = value.replace(/[^\d.]/g, '');
            } else if (label.includes('calendar-days-o')) {
              details.tenure = value;
            } else if (label.includes('people-behind-o')) {
              details.occupancy = value;
            } else if (label.includes('asterisk-o') && value?.includes('Master')) {
              details.title_type = value;
            } else if (label.includes('asterisk-o') && value?.includes('Bumi')) {
              details.unit_type = value;
            } else if (label.includes('new-project-o')) {
              details.developer = value;
            } else if (label.includes('block-o')) {
              details.total_units = value.replace(/[^\d]/g, '');
            }
          });
          return details;
        };

        const extractAmenities = () => {
          const result = { bedrooms: '0', bathrooms: '0', size: null };
          document.querySelectorAll('.amenity').forEach(div => {
            const text = div.innerText.toLowerCase();
            if (text.includes('bed')) result.bedrooms = div.innerText.replace(/[^\d]/g, '') || '0';
            if (text.includes('bath')) result.bathrooms = div.innerText.replace(/[^\d]/g, '') || '0';
            if (text.includes('sqft')) result.size = div.innerText.match(/[\d,]+/)?.[0].replace(/,/g, '') + ' sqft';
          });
          return result;
        };

        const extractAgent = () => {
          return {
            name: document.querySelector('.agent-name')?.innerText.trim() || null,
            profile: document.querySelector('.avatar-wrapper img')?.src || null
          };
        };

        const extractImages = () => {
          const images = new Set();
          document.querySelectorAll('.media-gallery-image-grid img.hui-image, .media-carousel-root img.hui-image')
            .forEach(img => {
              const src = img.getAttribute('src');
              if (src && src.includes('pgimgs.com')) images.add(src);
            });
          return [...images];
        };

        const extractFacilities = () => {
          return Array.from(document.querySelectorAll('[da-id="facilities-amenities-data"] p'))
            .map(el => el.innerText.trim())
            .filter(Boolean);
        };

        const extractPropertyType = () => {
            const items = document.querySelectorAll('.meta-table__item-wrapper');
            for (const item of items) {
              const icon = item.querySelector('img');
              const value = item.querySelector('.meta-table__item__wrapper__value')?.innerText.trim();
              if (icon && icon.alt === 'home-open-o') return value || null;
            }
            return null;
          };

        const meta = extractMetaDetails();
        const amenities = extractAmenities();
        const gallery = extractImages();
        const agent = extractAgent();
        const facilities = extractFacilities();

        return {
          title: getText('h1.title'),
          description: getText('.description-block-root .description') || getText('.description'),
          price: getText('.price .amount')?.replace(/[^\d]/g, ''),
          location: getText('.full-address'),
          property_type: extractPropertyType(),
          bedrooms: amenities.bedrooms,
          bathrooms: amenities.bathrooms,
          built_up: amenities.size,
          built_up_price: meta.psf,
          tenure: meta.tenure,
          agent_name: agent.name,
          agent_profile: agent.profile,
          images: gallery,
          url: window.location.href,
          developer: meta.developer,
          completion_year: meta.completion_year,
          total_units: meta.total_units,
          listed_on: meta.listed_on,
          title_type: meta.title_type,
          unit_type: meta.unit_type,
          occupancy: meta.occupancy,
          facilities
        };
      });

      if (!data.title || !data.images?.length) {
        console.warn(`⛔ Skipping due to missing data: ${url}`);
        continue;
      }

      const imageFilenames = (await Promise.all(
        data.images.map((imgUrl, j) => {
          const filename = `guru_property_${propertyIndex}_img${j + 1}.jpg`;
          return downloadImage(imgUrl, filename).then(() => filename).catch(() => null);
        })
      )).filter(Boolean);

      if (!imageFilenames.length) continue;

      const [existing] = await conn.execute(`SELECT id FROM properties WHERE url = ?`, [data.url]);
      if (existing.length > 0) {
        console.log(`⏩ Already exists: ${data.url}`);
        continue;
      }

      let agentProfileFilename = null;
      if (data.agent_profile?.startsWith('http')) {
        const ext = path.extname(new URL(data.agent_profile).pathname) || '.jpg';
        agentProfileFilename = `guru_agent_${propertyIndex}${ext}`;
        await downloadImage(data.agent_profile, agentProfileFilename).catch(() => null);
      }

      let latitude = null, longitude = null;

      if (data.location && typeof GOOGLE_API_KEY === 'string' && GOOGLE_API_KEY.trim() !== '') {
        try {
          const geocodeRes = await fetch(`https://maps.googleapis.com/maps/api/geocode/json?address=${encodeURIComponent(data.location)}&key=${GOOGLE_API_KEY}`);
          const geoData = await geocodeRes.json();

          if (geoData.status === 'OK' && geoData.results.length > 0) {
            const loc = geoData.results[0].geometry.location;
            latitude = loc.lat;
            longitude = loc.lng;
          } else {
            console.warn(`⚠️ Geocode failed: ${geoData.status}`);
          }
        } catch (err) {
          console.warn(`⚠️ Geocode error: ${err.message}`);
        }
      } else {
        console.warn('⚠️ Missing or invalid Google API key');
      }


      const propertyData = {
        user_id: null,
        title: data.title,
        price: data.price || null,
        location: data.location,
        description: data.description,
        property_type: data.property_type,
        bedrooms: parseInt(data.bedrooms) || 0,
        bathrooms: parseInt(data.bathrooms) || 0,
        built_up: data.built_up,
        furnishing: null,
        agent_profile: agentProfileFilename,
        agent_name: data.agent_name,
        contact_number: null,
        image: imageFilenames[0],
        url: data.url,
        google_map: null,
        listing_id: data.url.split('-').pop(),
        land_area_price: null,
        built_up_price: data.built_up_price,
        tenure: data.tenure,
        land_area: null,
        title_type: data.title_type,
        unit_type: data.unit_type,
        occupancy: data.occupancy,
        facing_direction: null,
        latitude,
        longitude,
        listing_type: 'sale',
        developer: data.developer,
        completion_year: data.completion_year,
        total_units: data.total_units,
        sale_status: null,
        completion_date: data.completion_year,
        listed_on: data.listed_on,
        psf: data.built_up_price,
        facilities: JSON.stringify(data.facilities || []),
      };

      const filtered = Object.entries(propertyData).filter(([_, v]) => v !== undefined);
      const columns = filtered.map(([k]) => k).join(', ');
      const placeholders = filtered.map(() => '?').join(', ');
      const values = filtered.map(([_, v]) => v);

      await conn.execute(`INSERT INTO properties (${columns}) VALUES (${placeholders})`, values);

      const [row] = await conn.execute(`SELECT id FROM properties WHERE url = ?`, [data.url]);
      const propertyId = row[0]?.id;

      if (propertyId) {
        for (const filename of imageFilenames) {
          await conn.execute(`INSERT INTO property_images (property_id, image_path) VALUES (?, ?)`, [propertyId, filename]);
        }
      }

      console.log(`✅ Inserted: ${data.title}`);
    } catch (err) {
      console.error(`❌ Error scraping ${url}:`, err.message);
    }

    index++;
    propertyIndex++;
    await delay(1500);
  }

  await browser.close();
  await conn.end();
})();

function delay(ms) {
  return new Promise(resolve => setTimeout(resolve, ms));
}

async function downloadImage(url, filename) {
  const res = await fetch(url);
  if (!res.ok) throw new Error(`Fetch failed: ${res.statusText}`);
  const destPath = path.join(__dirname, '..', 'public', 'images', filename);
  const stream = fs.createWriteStream(destPath);
  return new Promise((resolve, reject) => {
    res.body.pipe(stream);
    res.body.on('error', reject);
    stream.on('finish', resolve);
  });
}
