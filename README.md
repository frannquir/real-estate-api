# Real Estate Agency API

A simple and clean Laravel-based REST API for managing real estate properties. Built with simplicity in mind, featuring full CRUD operations for property management.

## 🏠 Features

- **Complete CRUD Operations**: Create, Read, Update, and Delete properties
- **Advanced Filtering**: Filter properties by type, price range, city, and status
- **Input Validation**: Comprehensive validation for all property data
- **Error Handling**: Clean error responses with proper HTTP status codes
- **Sample Data**: Pre-populated with realistic property examples
- **Clean API Design**: RESTful endpoints following Laravel conventions

## 🚀 Quick Start

### Prerequisites

- PHP 8.1 or higher
- Composer
- SQLite (default) or MySQL

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/your-username/real-estate-api.git
   cd real-estate-api
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   # Create SQLite database (default)
   touch database/database.sqlite
   
   # Run migrations
   php artisan migrate
   
   # Seed with sample data
   php artisan db:seed
   ```

5. **Start the server**
   ```bash
   php artisan serve
   ```

The API will be available at `http://localhost:8000`

## 📋 API Endpoints

### Health Check
- `GET /api/health` - Check if API is running

### Properties
- `GET /api/properties` - Get all properties (with pagination and filtering)
- `POST /api/properties` - Create a new property
- `GET /api/properties/{id}` - Get a specific property
- `PUT /api/properties/{id}` - Update a property (full update)
- `PATCH /api/properties/{id}` - Update a property (partial update)
- `DELETE /api/properties/{id}` - Delete a property

### Filtering Options

You can filter properties using query parameters:

```
GET /api/properties?property_type=house&min_price=500000&max_price=800000&city=Austin&status=available
```

Available filters:
- `property_type`: house, apartment, condo, townhouse, land
- `status`: available, sold, pending, off_market
- `min_price`: minimum price
- `max_price`: maximum price
- `city`: city name (partial match)

## 📊 Property Schema

```json
{
    "id": 1,
    "title": "Modern Downtown Condo",
    "description": "Beautiful 2-bedroom condo in the heart of downtown...",
    "price": 450000.00,
    "address": "123 Main Street, Apt 15B",
    "city": "New York",
    "state": "NY",
    "zip_code": "10001",
    "bedrooms": 2,
    "bathrooms": 2,
    "square_feet": 1200,
    "property_type": "condo",
    "status": "available",
    "listing_date": "2024-01-15",
    "created_at": "2024-01-15T10:00:00.000000Z",
    "updated_at": "2024-01-15T10:00:00.000000Z"
}
```

## 🧪 Testing the API

Use the included `api_test_examples.http` file with tools like:
- **Postman**: Import the HTTP requests
- **Insomnia**: Load the HTTP file
- **VS Code REST Client**: Open the file and click "Send Request"

### Example Requests

**Get all properties:**
```bash
curl -X GET "http://localhost:8000/api/properties"
```

**Create a property:**
```bash
curl -X POST "http://localhost:8000/api/properties" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Beautiful Beach House",
    "description": "Stunning oceanfront property...",
    "price": 890000.00,
    "address": "123 Ocean Drive",
    "city": "Malibu",
    "state": "CA",
    "zip_code": "90265",
    "bedrooms": 3,
    "bathrooms": 3,
    "square_feet": 2200,
    "property_type": "house",
    "status": "available",
    "listing_date": "2024-02-01"
  }'
```

## 🛠️ Development

### Project Structure

```
real-estate-api/
├── app/
│   ├── Http/Controllers/
│   │   └── PropertyController.php
│   └── Models/
│       └── Property.php
├── database/
│   ├── migrations/
│   │   └── create_properties_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── PropertySeeder.php
├── routes/
│   ├── api.php
│   └── web.php
├── config/
└── README.md
```

### Key Features Implemented

1. **Model & Migration**: Property model with comprehensive field definitions
2. **Controller**: RESTful controller with full CRUD operations
3. **Validation**: Input validation for all property fields
4. **Error Handling**: Custom middleware for clean error responses
5. **Seeding**: Sample data for testing and demonstration
6. **Filtering**: Advanced query filtering capabilities

## 🔧 Configuration

### Database Configuration

The API uses SQLite by default for simplicity. To use MySQL:

1. Update `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=real_estate
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

2. Create the database:
   ```sql
   CREATE DATABASE real_estate;
   ```

## 📝 API Response Format

All API responses follow a consistent format:

**Success Response:**
```json
{
    "status": "success",
    "message": "Operation completed successfully",
    "data": { /* response data */ }
}
```

**Error Response:**
```json
{
    "status": "error",
    "message": "Error description",
    "errors": { /* validation errors if applicable */ }
}
```

## 🚀 Deployment

For production deployment:

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Generate a strong `APP_KEY`
4. Configure your database
5. Run `php artisan config:cache`
6. Run `php artisan route:cache`

## 🤝 Contributing

This project was created for learning purposes. Feel free to:
- Report issues
- Suggest improvements
- Submit pull requests

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 🙏 Acknowledgments

- Built with [Laravel Framework](https://laravel.com/)
- Developed using [Claude Code](https://claude.ai/code)
- Created for demonstrating Laravel API development skills

---

**Perfect for job interviews and portfolio demonstrations!** 🎯

This API showcases:
✅ Laravel framework proficiency  
✅ RESTful API design  
✅ Database modeling and migrations  
✅ Input validation and error handling  
✅ Clean, maintainable code structure