# Database Setup Instructions

## MySQL Database Configuration

### Option 1: Using MySQL Command Line

1. **Connect to MySQL as root:**
   ```bash
   mysql -u root -p
   ```

2. **Create the database:**
   ```sql
   CREATE DATABASE elibrary CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Create a dedicated user (optional):**
   ```sql
   CREATE USER 'elibrary_user'@'localhost' IDENTIFIED BY 'your_secure_password';
   GRANT ALL PRIVILEGES ON elibrary.* TO 'elibrary_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

4. **Update your `.env` file with the credentials:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=elibrary
   DB_USERNAME=elibrary_user
   DB_PASSWORD=your_secure_password
   ```

### Option 2: Using phpMyAdmin

1. **Open phpMyAdmin** in your browser (usually `http://localhost/phpmyadmin`)

2. **Create a new database:**
   - Click "New" in the left sidebar
   - Database name: `elibrary`
   - Collation: `utf8mb4_unicode_ci`
   - Click "Create"

3. **Create a user (optional):**
   - Go to "User accounts" tab
   - Click "Add user account"
   - Username: `elibrary_user`
   - Password: `your_secure_password`
   - Host name: `localhost`
   - Grant all privileges on database `elibrary`
   - Click "Go"

### Option 3: Using MySQL Workbench

1. **Open MySQL Workbench**

2. **Create a new schema:**
   - Right-click in the Schema panel
   - Select "Create Schema"
   - Name: `elibrary`
   - Default Collation: `utf8mb4 - utf8mb4_unicode_ci`
   - Click "Apply"

3. **Create a user:**
   - Go to "Server" → "Users and Privileges"
   - Click "Add Account"
   - Login Name: `elibrary_user`
   - Password: `your_secure_password`
   - In "Schema Privileges" tab, add `elibrary` with all privileges

## Laravel Setup Commands

After setting up the database, run these commands in your project directory:

1. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

2. **Run migrations:**
   ```bash
   php artisan migrate
   ```

3. **Seed the database with sample data:**
   ```bash
   php artisan db:seed
   ```

4. **Create storage link:**
   ```bash
   php artisan storage:link
   ```

5. **Install and build frontend assets:**
   ```bash
   npm install
   npm run dev
   ```

6. **Start the development server:**
   ```bash
   php artisan serve
   ```

## Database Tables Created

The migrations will create these tables:

- `users` - User accounts (students, teachers, admins)
- `resources` - Digital library resources
- `waec_questions` - WAEC/WASSCE past questions
- `student_attempts` - Student practice test attempts
- `ai_queries` - AI assistant query history
- `password_reset_tokens` - Password reset functionality
- `sessions` - User sessions

## Default Login Credentials

After running the seeder, you can login with:

- **Admin:** admin@elibrary.com / password
- **Teacher:** teacher@elibrary.com / password  
- **Student:** student@elibrary.com / password

## Troubleshooting

### Common Issues:

1. **"Access denied for user" error:**
   - Check your database credentials in `.env`
   - Ensure the user has proper privileges
   - Try using `root` user temporarily

2. **"Database doesn't exist" error:**
   - Make sure you created the `elibrary` database
   - Check the database name in `.env`

3. **Migration errors:**
   - Ensure MySQL version is 5.7+ or 8.0+
   - Check if the database user has CREATE privileges

4. **Storage link error:**
   - Make sure the `storage` directory exists
   - Check file permissions

### Testing the Setup:

1. Visit `http://localhost:8000`
2. You should see the login page
3. Try logging in with the default credentials
4. Check if the dashboard loads properly

## Production Considerations

For production deployment:

1. **Change default passwords**
2. **Set `APP_DEBUG=false`**
3. **Use environment-specific database credentials**
4. **Set up proper file storage (AWS S3, etc.)**
5. **Configure proper mail settings**
6. **Set up SSL certificates**
7. **Use a production web server (Nginx/Apache)**
