# Simple Login Application

A PHP-based login and registration system with user profile management.

## Features
- User registration and login
- Password hashing for security
- User profile management
- Bootstrap styling
- MySQL database integration

## Deployment to Vercel

### Prerequisites
1. GitHub account
2. Vercel account
3. MySQL database (PlanetScale recommended)

### Steps to Deploy

1. **Push to GitHub**
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   git branch -M main
   git remote add origin https://github.com/yourusername/your-repo-name.git
   git push -u origin main
   ```

2. **Set up Database**
   - Create a free account at [PlanetScale](https://planetscale.com/)
   - Create a new database
   - Import the SQL file: `setup_database.sql`
   - Get your connection details

3. **Deploy to Vercel**
   - Go to [Vercel](https://vercel.com/)
   - Import your GitHub repository
   - Add environment variables:
     - `DB_HOST`: Your database host
     - `DB_USERNAME`: Your database username
     - `DB_PASSWORD`: Your database password
     - `DB_NAME`: Your database name

4. **Test Your Application**
   - Visit your Vercel URL
   - Register a new account
   - Login and update profile

## Local Development

1. Start XAMPP services (Apache + MySQL)
2. Import `setup_database.sql` to MySQL
3. Access via `http://localhost/simple-login-app/`

## Test Account
- Username: `testuser`
- Password: `test123`
