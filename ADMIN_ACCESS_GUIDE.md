# Restaurant Admin Access Guide

## How to Access Admin Pages

### Step 1: Start the Laravel Server
Make sure your Laravel development server is running:
```bash
php artisan serve
```
The application will be available at: `http://localhost:8000` or `http://127.0.0.1:8000`

### Step 2: Set Up Database (First Time Only)
Before accessing admin pages, make sure your database is set up:

1. **Configure your `.env` file** with MySQL settings:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=Restaurant
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

2. **Create the database** in MySQL:
   ```sql
   CREATE DATABASE Restaurant;
   ```

3. **Run migrations**:
   ```bash
   php artisan migrate
   ```

### Step 3: Create Your First User Account

#### Option A: Register via Web Interface
1. Go to: `http://localhost:8000/register`
2. Fill in:
   - Name
   - Email
   - Password
   - Confirm Password
3. Click "Register"
4. You'll be automatically logged in and redirected to the dashboard

#### Option B: Create User via Tinker (Command Line)
```bash
php artisan tinker
```
Then run:
```php
$user = \App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@restaurant.com',
    'password' => bcrypt('password123')
]);
```

### Step 4: Access Admin Pages

Once logged in, you can access:

#### Main Dashboard
- **URL**: `http://localhost:8000/dashboard`
- **Description**: Overview with statistics and quick actions

#### Category Management
- **List Categories**: `http://localhost:8000/categories`
- **Create Category**: `http://localhost:8000/categories/create`
- **Edit Category**: `http://localhost:8000/categories/{id}/edit`

#### Meal Management
- **List Meals**: `http://localhost:8000/meals`
- **Create Meal**: `http://localhost:8000/meals/create`
- **Edit Meal**: `http://localhost:8000/meals/{id}/edit`

#### Profile
- **Edit Profile**: `http://localhost:8000/profile`

### Step 5: Adding Categories and Meals

#### Adding a Category:
1. Go to Dashboard → Click "Categories" in sidebar
2. Click "Add New Category" button
3. Enter category name (e.g., "Pizza", "Drinks", "Desserts")
4. Click "Create Category"
5. The slug will be generated automatically

#### Adding a Meal:
1. Go to Dashboard → Click "Meals" in sidebar
2. Click "Add New Meal" button
3. Fill in:
   - **Meal Name**: e.g., "Margherita Pizza"
   - **Category**: Select from dropdown
   - **Price**: e.g., 12.99
   - **Description**: Optional description
   - **Image**: Upload an image (optional, max 2MB)
4. Click "Create Meal"

### Quick Access URLs

| Page | URL |
|------|-----|
| Home Page | `/` |
| Login | `/login` |
| Register | `/register` |
| Dashboard | `/dashboard` |
| Categories List | `/categories` |
| Create Category | `/categories/create` |
| Meals List | `/meals` |
| Create Meal | `/meals/create` |

### Navigation Tips

- **From Home Page**: Click "Login" or "Register" in the navigation
- **From Dashboard**: Use the sidebar to navigate to Categories or Meals
- **Quick Actions**: Dashboard has quick action buttons to add new items

### Troubleshooting

**Can't access admin pages?**
- Make sure you're logged in
- Check if you've run migrations: `php artisan migrate`
- Verify database connection in `.env` file

**Images not showing?**
- Run: `php artisan storage:link`
- Make sure images are uploaded to `storage/app/public/meals/`

**Getting 404 errors?**
- Clear route cache: `php artisan route:clear`
- Clear config cache: `php artisan config:clear`

