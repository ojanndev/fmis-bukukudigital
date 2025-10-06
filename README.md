# BukuKu Digital

## About

BukuKu Digital is a financial management application designed for UMKM (Micro, Small, and Medium Enterprises) in Indonesia. It follows a 5-step approach to help business owners manage their finances effectively without stress and burnout, inspired by Kelly Patricia's methodology.

## Features

- 5-step financial management workflow based on Kelly Patricia's methodology:
  1. Separate Personal and Business Finances
  2. Record All Transactions
  3. Group and Categorize Transactions
  4. Create Financial Reports
  5. Analyze and Make Decisions
- Business profile setup
- Transaction recording (Income and Expenses)
- Category management
- Financial reporting (Profit & Loss, Cash Flow)
- Data insights and recommendations
- File upload with basic OCR for receipts
- PDF export functionality
- Freemium model with basic and premium features

## Tech Stack

- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Blade Templates with Tailwind CSS
- **Database**: MySQL 8.0
- **Authentication**: Laravel Breeze

## Installation

### Prerequisites

- PHP >= 8.2
- MySQL >= 8.0 or MariaDB >= 10.2
- Composer
- Node.js and NPM

### Steps

1. Clone the repository:
   ```bash
   git clone <repository-url> bukuku-digital
   cd bukuku-digital
   ```

2. Install PHP dependencies:
   ```bash
   composer install
   ```

3. Install JavaScript dependencies:
   ```bash
   npm install
   ```

4. Copy `.env.example` to `.env` and configure your environment:
   ```bash
   cp .env.example .env
   ```

5. Generate application key:
   ```bash
   php artisan key:generate
   ```

6. Configure your database settings in `.env`, then run migrations:
   ```bash
   php artisan migrate
   ```

7. Build frontend assets:
   ```bash
   npm run dev
   ```
   Or for production:
   ```bash
   npm run build
   ```

## Usage

After installation, you can run the application using Laravel's built-in server:

```bash
php artisan serve
```

Then visit `http://localhost:8000` in your browser.

## Deployment

For production deployment, please refer to [DEPLOYMENT.md](DEPLOYMENT.md) for detailed instructions.

Automated deployment scripts are available:
- For Linux/Mac: [deploy.sh](deploy.sh)
- For Windows: [deploy.bat](deploy.bat)

## Testing

Run the test suite:

```bash
php artisan test
```

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This application is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Contact

Project Link: [https://github.com/your-username/bukuku-digital](https://github.com/your-username/bukuku-digital)