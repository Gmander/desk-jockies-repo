# Desk Jockies Web App

A modern web application built with Vue 3, TypeScript, and Laravel.

## Tech Stack

### Frontend
- **Vue 3** - Progressive JavaScript framework
- **TypeScript** - Type-safe JavaScript
- **Vite** - Next generation frontend tooling
- **Vue Router** - Official router for Vue.js
- **Pinia** - State management for Vue

### Backend
- **Laravel 12** - PHP web application framework
- **Laravel Sanctum** - API authentication
- **SQLite** - Database (default)

## Project Structure

```
desk-jockies-repo/
├── backend/          # Laravel backend API
│   ├── app/
│   ├── routes/
│   ├── config/
│   └── ...
├── frontend/         # Vue + TypeScript frontend
│   ├── src/
│   │   ├── components/
│   │   ├── views/
│   │   ├── router/
│   │   └── stores/
│   └── ...
└── README.md
```

## Getting Started

### Prerequisites
- PHP 8.3+
- Composer
- Node.js 20+
- npm or yarn

### Backend Setup

1. Navigate to the backend directory:
   ```bash
   cd backend
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Copy environment file (already done during installation):
   ```bash
   cp .env.example .env
   ```

4. Generate application key (already done):
   ```bash
   php artisan key:generate
   ```

5. Run migrations (already done):
   ```bash
   php artisan migrate
   ```

6. Start the development server:
   ```bash
   php artisan serve
   ```

   The Laravel API will be available at `http://localhost:8000`

### Frontend Setup

1. Navigate to the frontend directory:
   ```bash
   cd frontend
   ```

2. Install dependencies:
   ```bash
   npm install
   ```

3. Configure environment variables (optional):
   ```bash
   cp .env.example .env
   ```
   
   Edit `.env` to change the API URL if your backend runs on a different port.

4. Start the development server:
   ```bash
   npm run dev
   ```

   The Vue application will be available at `http://localhost:5173`

## API Endpoints

### Available Routes

- `GET /api/hello` - Returns a welcome message from the API
- `GET /api/hello/{id}` - Returns details for a specific item

### Example Response

```json
{
  "message": "Hello from Laravel API!",
  "timestamp": "2025-10-15 18:00:00",
  "status": "success"
}
```

## Development

### Running the Full Stack

1. Start the Laravel backend in one terminal:
   ```bash
   cd backend && php artisan serve
   ```

2. Start the Vue frontend in another terminal:
   ```bash
   cd frontend && npm run dev
   ```

3. Open your browser and navigate to `http://localhost:5173`

### Testing the API Integration

The home page includes an API test component that demonstrates:
- Basic API calls to the Laravel backend
- Fetching data by ID
- Error handling
- TypeScript type safety

## Building for Production

### Frontend
```bash
cd frontend
npm run build
```

Configure the API URL by copying `.env.example` to `.env` and updating `VITE_API_URL` with your production backend URL.

### Backend
Ensure your environment is properly configured for production:
- Set `APP_ENV=production` in `.env`
- Set `APP_DEBUG=false`
- Configure your production database
- **Update CORS settings** in `config/cors.php` to restrict `allowed_origins` to your frontend domain (currently set to `*` for development)
- Run `php artisan config:cache`
- Run `php artisan route:cache`

## Features

- ✅ Vue 3 with Composition API
- ✅ TypeScript for type safety
- ✅ Laravel REST API
- ✅ CORS configured for local development
- ✅ Router setup with multiple views
- ✅ State management with Pinia
- ✅ Modern development tooling with Vite
- ✅ API authentication ready (Laravel Sanctum)

## License

This is a test repository.
