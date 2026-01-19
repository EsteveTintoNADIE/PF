# La Mia Mama – Final Project

Final Project – Web Development Apps  
React + Vite (Front-End) & Laravel (Back-End)

---

## Project Description

La Mia Mama is a full-stack web application for a pizza restaurant.

Users can see the pizzas, add them to a cart, make orders and leave reviews.
The project connects a React front-end with a Laravel API and database in that case i use (phpMyAdmin).

---

## What can users do?

### Normal User
- Register and login
- See all pizzas
- Filter pizzas by category
- Add pizzas to the cart
- Make orders
- Leave reviews with stars (We can macke text reviews)

### Admin
First you have to login with the admin account in frontend part and next u can see the admin panel in backend part
- Login as admin (The login is in Larable): http://localhost/admin/users
- Access an admin panel made with Blade
- See all users
- Change user roles (user / admin)

---

## Database

The database has these tables:

- users
- categories
- pizzas
- orders
- order_items
- reviews

Relations:
- A user can have many orders
- A pizza belongs to a category
- A pizza can have many reviews
- A review belongs to a user and a pizza

Factories and seeders are used to create test data.

---

## Authentication

- Login and register system
- Protected routes
- Two roles: user and admin
- Admin routes use a custom middleware (`IsAdmin`)
- API uses Bearer Token authentication

---

## API (Main Endpoints)

- `POST /api/login` → user login
- `POST /api/register` → user register
- `GET /api/pizzas` → get all pizzas
- `POST /api/pizzas/{id}/reviews` → add a review
- `POST /api/orders` → create an order

---

## Front-End Routes

- `/` → home and pizza list
- `/login` → login page
- `/register` → register page
- `/cart` → shopping cart

State is managed with React Context:
- AuthContext
- CartContext

---

## Design

- Bootstrap for layout and cards
- Responsive design
- Simple and clear UI
- Navigation bar with cart counter

---

## How to run the project

### Backend (Laravel)
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

---

### Frontend (REAC)
npm install
npm run dev



### Conclusio
No estic satisfet del tot amb el meu treball per varies raons.
Hi ha parts del backend que tinc fetes pero no las arribo a implementar al frontend,
la causa principal es la cantitat d'errors que vaig tenir al conectar un amb l'altre.

També estic una mica insatisfet pel fet que he necesitat molta aguda per tirar el projecte endevant, ja sigui de tutorials, informacio per internet i alguna part amb IA ja que si no, no m'han sortia.

Tenia error que no sabia arreglar. En part es culpa meva per no preguntar tot i tenir l'ajuda del profesorat.

Per altre banda el que tinc fet m'agrade, per part de disseny considero que es millorable, però està be.
Per part de codi, crec que podria ser mes optim ja que la majoria de la part visual no se si va on l'he posat o seria millor fer-ho d'un altre manera en comptes de fer molt codi en el return (no em se explicar).

