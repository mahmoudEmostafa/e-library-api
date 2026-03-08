📚 E-Library API
📖 Project Overview

E-Library is a RESTful API built using Laravel that simulates a digital library platform where users can browse, download, review, and comment on books.

The system provides a structured backend architecture that demonstrates modern Laravel development practices such as API Resources, Form Requests, Events, Jobs, Middleware, Traits, and Role-Based Access Control.

The project aims to showcase backend engineering skills and the ability to design scalable and maintainable APIs.

🚀 Features
Authentication System

User Registration

User Login

Token-based Authentication

Social Login with Google

Change Password

Authentication is implemented using Laravel API tokens to secure endpoints.

Books Management

The system provides full CRUD operations for books.

Features include:

Create books

Update books

Delete books

Upload book files (PDF)

Upload book cover images

Retrieve all books

View detailed information for a specific book

Books can belong to multiple categories.

Categories Management

Books are organized using categories.

Features include:

Create categories

Update categories

Delete categories

Assign categories to books

Retrieve books by category

Reviews System

Users can leave reviews for books.

Features:

Add review

View book reviews

Associate reviews with users and books

Comments System

Users can comment on books.

Features:

Create comments

Retrieve comments for a book

Automatic comments count update

The system uses events and background jobs to update comment counters efficiently.

Favorites System

Users can add books to their favorites list.

Features include:

Add book to favorites

Remove book from favorites

Retrieve favorite books list

Favorites functionality is implemented using a reusable Trait.

Download Tracking

The system tracks book downloads to maintain usage statistics.

Each download record contains:

User information

Book information

Download timestamp

👮 Role & Permission System

The system includes role-based access control.

Roles include:

Admin

User

Admins can:

Manage books

Manage categories

Control system data

🧱 Architecture

The project follows the MVC architecture provided by Laravel.

Structure includes:

Controllers
Models
API Resources
Form Requests
Events
Listeners
Jobs
Middleware
Traits
Helpers

This separation ensures maintainability and scalability.

⚙️ Technologies Used

Main technologies used in the project:

PHP

Laravel

MySQL

RESTful APIs

JSON API Responses

Key Laravel features used:

Eloquent ORM

API Resources

Form Request Validation

Middleware

Events & Listeners

Jobs & Queues

Observers

Traits

Helpers

Migrations

Seeders

🧠 Advanced Laravel Concepts Implemented
API Resources

API Resources are used to format responses consistently.

Examples:

BookResource

UserResource

CommentResource

ReviewResource

Form Requests

Form Requests handle validation logic and keep controllers clean.

Examples:

RegisterUserRequest

LoginUserRequest

StoreBookRequest

UpdateBookRequest

StoreReviewRequest

ChangePasswordRequest

Events and Listeners

Events are used to trigger actions after specific operations.

Example:

When a comment is created:

an event is triggered

a listener logs the activity

a background job updates the book comments count

Jobs & Queues

Jobs are used for background processing.

Example jobs:

UpdateCommentCount

RecalculateBookCommentsCount

This prevents slowing down the main request.

Observers

Observers monitor model events automatically.

Example:

CommentObserver handles logic when comments are created or deleted.

Middleware

Custom middleware protects certain routes.

Example:

AdminMiddleware restricts admin-only endpoints.

Traits

Traits are used to reuse logic across models.

Example:

HasFavourites trait manages favorite books functionality.

🗄 Database Structure

Main tables in the system:

users

books

categories

book_category

reviews

comments

downloads

favourites

personal_access_tokens

roles

permissions

🔗 API Example Endpoints
Method	Endpoint	Description
POST	/api/register	Register new user
POST	/api/login	Login user
GET	/api/books	Get all books
GET	/api/books/{id}	Get book details
POST	/api/books	Create new book
PUT	/api/books/{id}	Update book
DELETE	/api/books/{id}	Delete book
POST	/api/reviews	Add review
POST	/api/comments	Add comment
GET	/api/favorites	Get user favorites
🧪 API Testing

The API can be tested using tools like:

Postman

Insomnia

🛠 Installation

Clone the repository

git clone <repository-url>

Install dependencies

composer install

Copy environment file

cp .env.example .env

Generate application key

php artisan key:generate

Run database migrations

php artisan migrate

Seed the database

php artisan db:seed

Run the application

php artisan serve
🎯 Project Purpose

The goal of this project is to demonstrate backend development skills using Laravel including:

RESTful API design

scalable architecture

clean code practices

advanced Laravel features

This project can be used as part of a backend developer portfolio.

👨‍💻 Author

Mahmoud Mostafa
Backend Developer – Laravel