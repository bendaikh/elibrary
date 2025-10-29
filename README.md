# AI-Powered Digital Library (E-Library) for Schools

A modern Laravel + Vue.js + Blade application for schools to manage digital resources, WAEC/WASSCE past questions, and AI-powered study assistance.

## Features

- 📚 **Digital Library**: Browse resources organized by subject and class level
- 📝 **WAEC/WASSCE Practice**: Practice past exam questions with instant grading
- 🤖 **AI Study Assistant**: Get AI-powered explanations and study guidance
- 👥 **Multi-role System**: Separate dashboards for Students, Teachers, and Admins
- 📊 **Analytics**: Track student performance and progress
- 🎨 **Modern UI**: Beautiful, responsive interface built with Tailwind CSS

## Requirements

- PHP >= 8.1
- Composer
- Node.js >= 18
- MySQL/MariaDB
- Laravel 10.x

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd elibrary
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Update database configuration in `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=elibrary
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Run migrations and seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Create storage link**
   ```bash
   php artisan storage:link
   ```

8. **Build frontend assets**
   ```bash
   npm run dev
   # or for production
   npm run build
   ```

9. **Start the development server**
   ```bash
   php artisan serve
   ```

10. **Open in browser**
    ```
    http://localhost:8000
    ```

## Default Login Credentials

After running the seeder, you can login with:

- **Admin**: admin@elibrary.com / password
- **Teacher**: teacher@elibrary.com / password
- **Student**: student@elibrary.com / password

## Project Structure

```
elibrary/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── API/
│   │   │   │   ├── ResourceController.php
│   │   │   │   ├── WaecQuestionController.php
│   │   │   │   ├── StudentAttemptController.php
│   │   │   │   └── AiAssistantController.php
│   │   │   ├── AuthController.php
│   │   │   └── DashboardController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   └── Models/
│       ├── User.php
│       ├── Resource.php
│       ├── WaecQuestion.php
│       ├── StudentAttempt.php
│       └── AiQuery.php
├── database/
│   └── migrations/
│       ├── create_users_table.php
│       ├── create_resources_table.php
│       ├── create_waec_questions_table.php
│       ├── create_student_attempts_table.php
│       └── create_ai_queries_table.php
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   ├── auth/
│   │   │   ├── login.blade.php
│   │   │   └── register.blade.php
│   │   └── dashboard/
│   │       ├── student.blade.php
│   │       ├── teacher.blade.php
│   │       └── admin.blade.php
│   ├── js/
│   │   ├── app.js
│   │   ├── bootstrap.js
│   │   └── components/
│   │       ├── AiAssistant.vue
│   │       ├── ResourceGrid.vue
│   │       └── WaecPractice.vue
│   └── css/
│       └── app.css
└── routes/
    └── web.php
```

## Key Features Explained

### 1. Digital Library
- Browse resources by subject, class level, and type
- Resources include textbooks, journals, videos, past questions, and teacher notes
- Beautiful card-based UI with icons

### 2. WAEC/WASSCE Practice
- Filter questions by year and subject
- Practice mode with instant grading
- Explanation for each answer
- Track performance analytics

### 3. AI Study Assistant
- Natural language queries
- Context-aware responses
- Question history
- Study tips and guidance

### 4. User Roles
- **Student**: Browse resources, practice questions, use AI assistant
- **Teacher**: Upload resources, track student progress
- **Admin**: Manage all resources, users, and system settings

## API Endpoints

### Resources
- `GET /api/resources` - List all resources
- `GET /api/resources/{id}` - Get resource details
- `POST /api/resources` - Create resource (Teacher/Admin)
- `PUT /api/resources/{id}` - Update resource (Teacher/Admin)
- `DELETE /api/resources/{id}` - Delete resource (Teacher/Admin)

### WAEC Questions
- `GET /api/waec-questions` - List questions
- `GET /api/waec-questions/{id}` - Get question details
- `POST /api/waec-questions/practice` - Start practice test
- `POST /api/waec-questions` - Create question (Admin)

### Student Attempts
- `POST /api/attempts/submit` - Submit answer
- `GET /api/attempts/history` - Get attempt history
- `GET /api/attempts/analytics` - Get performance analytics

### AI Assistant
- `POST /api/ai/ask` - Ask AI question
- `GET /api/ai/history` - Get query history

## AI Integration

Currently, the AI assistant uses a simple rule-based system. To integrate with a real AI service (like OpenAI):

1. Install OpenAI PHP SDK:
   ```bash
   composer require openai-php/laravel
   ```

2. Update `AiAssistantController.php` to use the OpenAI API

3. Add your API key to `.env`:
   ```env
   OPENAI_API_KEY=your_key_here
   ```

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

MIT License

## Support

For support, email support@elibrary.com or create an issue in the repository.

