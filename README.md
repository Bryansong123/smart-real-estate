# 🏠 Smart Real Estate Platform

Welcome to the Smart Real Estate Platform — a powerful, web-based system designed to simplify how people search, compare, and evaluate properties. Whether you're a buyer, renter, or investor, this platform uses intelligent tools to guide better property decisions in Malaysia's real estate market.

---

## 🌟 Key Highlights

### 🔍 1. Smart Property Search
- Filter listings by price, location, property type, size, bedrooms, furnishing, and more.
- Fast and intuitive search interface using Bootstrap 5 and Laravel Blade.

### ❤️ 2. Wishlist System
- Save favorite properties with a single click.
- Add or remove properties via AJAX-enabled heart button.

### 🤖 3. AI Chatbot Assistant
- GPT-powered chatbot answers property-related questions instantly.
- Ask about pricing, amenities, nearby schools, mortgage estimates, or agent contacts.

### 📊 4. AI Property Price Prediction Tool
- Built with a trained **Random Forest** machine learning model.
- Predicts price based on 20+ property features and 40+ possible facilities.
- REST API endpoint available for frontend use or integration with chatbot.

### 🧠 5. Web Scraping Integration
- Puppeteer-based scraper collects live property listings from third part websites (EdgeProp & Property Guru).
- Extracts full details, agent info, image galleries, and geocodes locations.

---

## 🧰 Technology Stack

- **Backend:** Laravel (PHP)
- **Frontend:** Blade Templating + Bootstrap 5
- **Database:** MySQL
- **AI Chatbot:** OpenAI GPT API
- **Prediction Model:** Python (Flask + Scikit-learn)
- **Scraper:** Node.js + Puppeteer
- **Map Integration:** Google Maps API

---

## 📦 What's Inside?

| Module                 | Description                                                                 |
|------------------------|-----------------------------------------------------------------------------|
| `property`             | Browse listings with filters and map previews                              |
| `wishlist`             | Manage favorite properties                                                  |
| `property detail`      | View full info, image gallery, agent contact, mortgage calculator           |
| `chatbot`              | Interact with GPT-powered assistant for property-related help               |
| `price predictor`      | AI model to estimate property price from custom input                       |
| `scraper`              | Auto-scrape properties from public listing sites and store into the database |

---

## 🔐 Access & Usage

This project is currently intended for academic and demo purposes. If you're an evaluator or team member:

1. **Run the Laravel backend** locally (`php artisan serve`)
2. **Start the ML prediction API** (`python app.py`)
3. **Visit the website** at `http://localhost:8000`
4. **Test the AI chatbot**, filters, and prediction tool

📁 You can view screenshots, test cases, and architecture explanation in the `/docs/` folder (if shared).

---

## 📊 Model Performance

The price predictor is trained on thousands of real listings with:

- ✅ Mean Absolute Error (MAE): ± RM 48,000  
- ✅ R² Score: 0.89 (very good prediction accuracy)  
- ✅ Visual results: See `prediction_accuracy_plot.png`

---

## 📧 Contact

Project Lead: **Bryan Song Ching Hang**  
University Final Year Project (2025)  
Email: `your.email@example.com`

---

## 📄 License

This project is released under the MIT License. You are free to use, adapt, or extend it with credit.

---

> This README is intended to help you understand what the platform offers, how it works, and what intelligent tools it uses — before diving into the code.
