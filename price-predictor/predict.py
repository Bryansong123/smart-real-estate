import pandas as pd
from flask import Flask, request, jsonify
from sklearn.ensemble import RandomForestRegressor
from sklearn.preprocessing import LabelEncoder
from sqlalchemy import create_engine
from sklearn.model_selection import train_test_split
from sklearn.metrics import mean_absolute_error, mean_squared_error, r2_score
import matplotlib.pyplot as plt
import matplotlib.ticker as ticker
import joblib
import numpy as np
import re

app = Flask(__name__)

# ✅ Connect to MySQL
engine = create_engine("mysql+mysqlconnector://root:@127.0.0.1/capstone")

# ✅ Load data (only Website 1 columns)
query = """
SELECT id, price, location, property_type, bedrooms, bathrooms, built_up, 
       tenure, land_area, latitude, longitude, listing_type
FROM properties
WHERE listing_type = 'sale' AND price IS NOT NULL
"""
df = pd.read_sql(query, engine)
print(f"✅ Loaded {len(df)} rows")

# ✅ Clean numeric fields
def clean_area(value):
    if pd.isna(value):
        return None
    value = re.sub(r'[^\d.]', '', str(value))
    try:
        return float(value)
    except:
        return None

df['built_up'] = df['built_up'].apply(clean_area)
df['land_area'] = df['land_area'].apply(clean_area)
df['latitude'] = pd.to_numeric(df['latitude'], errors='coerce')
df['longitude'] = pd.to_numeric(df['longitude'], errors='coerce')

# ✅ Drop incomplete rows
df = df.dropna(subset=['price', 'built_up', 'bedrooms', 'bathrooms'])

# ✅ Convert price to numeric
df['price'] = df['price'].replace('[\$,RM\s,]', '', regex=True).astype(float)

# ✅ Fill missing values
df['land_area'] = df['land_area'].fillna(df['land_area'].median())
df['latitude'] = df['latitude'].fillna(df['latitude'].median())
df['longitude'] = df['longitude'].fillna(df['longitude'].median())
df['tenure'] = df['tenure'].fillna('Unknown')
df['property_type'] = df['property_type'].fillna('Unknown')
df['location'] = df['location'].fillna('Unknown')

# ✅ Encode categorical features
cat_cols = ['location', 'property_type', 'tenure']
encoders = {}
for col in cat_cols:
    le = LabelEncoder()
    unique_vals = list(df[col].unique())
    if 'Unknown' not in unique_vals:
        unique_vals.append('Unknown')
    le.fit(unique_vals)
    df[col] = le.transform(df[col])
    encoders[col] = le

# ✅ Features
features = [
    'location', 'property_type', 'built_up', 'bedrooms', 'bathrooms',
    'tenure', 'land_area', 'latitude', 'longitude'
]

# ✅ Target (price)
X = df[features]
y = np.log1p(df['price'])

# ✅ Train/Test split
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

# ✅ Model
model = RandomForestRegressor(n_estimators=400, max_depth=15, random_state=42, n_jobs=-1)
model.fit(X_train, y_train)

# ✅ Evaluation
y_pred = np.expm1(model.predict(X_test))
actual = np.expm1(y_test)
mae = mean_absolute_error(actual, y_pred)
rmse = mean_squared_error(actual, y_pred) ** 0.5
r2 = r2_score(actual, y_pred)

print("✅ Model Evaluation:")
print(f"MAE  : RM {mae:,.2f}")
print(f"RMSE : RM {rmse:,.2f}")
print(f"R²   : {r2:.2f}")

# ✅ Plot
plt.figure(figsize=(10, 6))
plt.scatter(actual, y_pred, alpha=0.6, edgecolors='k')
plt.plot([actual.min(), actual.max()], [actual.min(), actual.max()], 'r--')
plt.xlabel("Actual Price (RM)")
plt.ylabel("Predicted Price (RM)")
plt.title("Actual vs Predicted Prices (Website 1)")
plt.grid(True)
plt.gca().xaxis.set_major_formatter(ticker.FuncFormatter(lambda x, _: f'RM{x:,.0f}'))
plt.gca().yaxis.set_major_formatter(ticker.FuncFormatter(lambda y, _: f'RM{y:,.0f}'))
plt.tight_layout()
plt.savefig("prediction_accuracy_plot.png")

# ✅ Save
joblib.dump(model, 'model.pkl')
joblib.dump(encoders, 'encoders.pkl')
joblib.dump(features, 'features.pkl')

# ✅ Flask API
@app.route('/predict', methods=['POST'])
def predict():
    input_data = request.get_json()
    encoded_input = []
    for col in features:
        if col in cat_cols:
            value = input_data.get(col, 'Unknown')
            le = encoders[col]
            encoded_value = le.transform([value])[0] if value in le.classes_ else le.transform(['Unknown'])[0]
        else:
            try:
                encoded_value = float(input_data.get(col, 0))
            except:
                encoded_value = 0
        encoded_input.append(encoded_value)

    predicted_log_price = model.predict([encoded_input])[0]
    price = np.expm1(predicted_log_price)
    return jsonify({'predicted_price': round(price, 2)})

if __name__ == '__main__':
    app.run(debug=True)
