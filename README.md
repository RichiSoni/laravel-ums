# laravel-ums

A full-stack **User Management System** built with **Laravel** and **Blade** templating. Includes product management with categories and tags, Google OAuth login, role-based access control, and policy-based authorization.

---

##  Features

-  Standard authentication (register, login, logout) via **Laravel Breeze**
-  **Google OAuth** login via Laravel Socialite
-  User profile management (update info, change password, delete account)
-  **Product CRUD** with category & tag relationships (Many-to-Many)
-  **Category CRUD** and **Tag CRUD**
-  **Policy-based authorization** — only product owners can edit/delete
-  **Admin role** — only admins can delete products
-  Many-to-Many relationship (Products ↔ Tags) with `sync()`
-  Server-side validation using Form Requests and inline `validate()`
-  **Blade** views with Tailwind CSS

---

## 🛠️ Tech Stack

- **PHP** >= 8.2
- **Laravel** >= 11.x
- **Laravel Breeze** — authentication scaffolding
- **Laravel Socialite** — Google OAuth
- **Blade** — server-side templating
- **Tailwind CSS** — styling
- **MySQL** — database

---

## ⚙️ Installation & Setup

### 1. Clone the repository

```bash
git clone https://github.com/your-username/laravel-ums.git
cd laravel-ums
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install Node dependencies

```bash
npm install && npm run build
```

### 4. Copy environment file

```bash
cp .env.example .env
```

### 5. Generate application key

```bash
php artisan key:generate
```

### 6. Configure your `.env`

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_ums
DB_USERNAME=root
DB_PASSWORD=

# Google OAuth (get from Google Cloud Console)
GOOGLE_CLIENT_ID=your-client-id
GOOGLE_CLIENT_SECRET=your-client-secret
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
```

### 7. Run migrations

```bash
php artisan migrate
```

### 8. Start the development server

```bash
php artisan serve
```

Visit [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 🔑 Google OAuth Setup

1. Go to [Google Cloud Console](https://console.cloud.google.com)
2. Create a new project → Enable **Google+ API**
3. Create OAuth 2.0 credentials
4. Add `http://127.0.0.1:8000/auth/google/callback` as an authorized redirect URI
5. Copy your **Client ID** and **Client Secret** into `.env`

---

## 🌐 Web Routes

###  Authentication

| Method | URL | Description |
|--------|-----|-------------|
| `GET` | `/` | Welcome page |
| `GET/POST` | `/register` | Register |
| `GET/POST` | `/login` | Login |
| `POST` | `/logout` | Logout |
| `GET` | `/auth/google` | Redirect to Google OAuth |
| `GET` | `/auth/google/callback` | Google OAuth callback |

###  Profile *(auth required)*

| Method | URL | Description |
|--------|-----|-------------|
| `GET/PATCH` | `/profile` | View & update profile |
| `DELETE` | `/profile` | Delete account |

###  Products *(auth required)*

| Method | URL | Description | Policy |
|--------|-----|-------------|--------|
| `GET` | `/products` | List all products | All users |
| `GET` | `/products/create` | Create form | All users |
| `POST` | `/products` | Store product | All users |
| `GET` | `/products/{id}/edit` | Edit form | Owner only |
| `PUT` | `/products/{id}` | Update product | Owner only |
| `DELETE` | `/products/{id}` | Delete product | Admin only |

###  Categories & Tags *(auth required)*

| Resource | URL | Description |
|----------|-----|-------------|
| Categories | `/categories` | Full CRUD |
| Tags | `/tags` | Full CRUD |

---

##  Database Schema

| Table | Key Fields |
|-------|-----------|
| `users` | `id`, `name`, `email`, `password`, `role`, `google_id` |
| `products` | `id`, `name`, `price`, `category_id`, `user_id` |
| `categories` | `id`, `name` |
| `tags` | `id`, `name` |
| `product_tag` | `product_id`, `tag_id` *(pivot)* |

---

##  Authorization

| Action | Who |
|--------|-----|
| View products | Any logged-in user |
| Create product | Any logged-in user |
| Edit product | Owner only |
| Delete product | Admin only |

---

##  Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/               # Breeze auth controllers
│   │   ├── GoogleAuthController.php
│   │   ├── ProductController.php
│   │   ├── CategoryController.php
│   │   ├── TagController.php
│   │   └── ProfileController.php
│   └── Middleware/
│       └── AdminMiddleware.php
├── Models/
│   ├── User.php
│   ├── Product.php     # belongsTo Category, belongsToMany Tags
│   ├── Category.php    # hasMany Products
│   └── Tag.php         # belongsToMany Products
├── Policies/
│   └── ProductPolicy.php
resources/
└── views/
    ├── product/        # index, create, edit
    ├── category/       # index, create, edit
    ├── Tag/            # index, create, edit
    ├── profile/        # edit, partials
    └── auth/           # login, register, etc.
```

---