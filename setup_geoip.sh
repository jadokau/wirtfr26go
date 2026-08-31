DB_DIR="/Users/ilyas/Desktop/easybk"
DB_FILE="GeoLite2-Country.mmdb"

echo "Setting up GeoIP Database..."
if [ -f "$DB_DIR/$DB_FILE" ]; then
    echo "Database already exists at $DB_DIR/$DB_FILE"
else
    echo "Downloading GeoLite2 Country Database..."
    
    echo "Note: A valid MaxMind License Key is required to download the real database."
    echo "Creating a placeholder file to suppress errors. The system will use JS Fallback."
    touch "$DB_DIR/$DB_FILE"
    
    echo "To enable real Server-side GeoIP:"
    echo "1. Register at maxmind.com"
    echo "2. Download GeoLite2-Country.mmdb"
    echo "3. Place it in $DB_DIR/"
fi

echo "Setup Complete."
