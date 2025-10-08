# Seller Employee Management System

## Overview
This system allows sellers to create and manage employees with specific roles and permissions, similar to the admin employee system. Each seller can create their own employees who can only access data belonging to that specific seller.

## Features

### 1. Seller Employee Management
- **Create Employees**: Sellers can create new employees with specific roles
- **Manage Employees**: View, edit, and update employee information
- **Employee Status**: Enable/disable employees
- **Data Isolation**: Employees can only access their seller's data

### 2. Custom Role Management
- **Create Roles**: Sellers can create custom roles with specific permissions
- **Module Permissions**: Assign permissions to different modules:
  - Product Management
  - Order Management
  - Customer Management
  - Report Management
  - Coupon Management
  - Delivery Man Management

### 3. Authentication
- **Separate Login**: Employees have their own login system
- **Secure Access**: Employees can only access their assigned seller's data
- **Session Management**: Proper session handling for employee accounts

## Database Structure

### Tables Created
1. **seller_roles**: Stores custom roles created by sellers
2. **seller_employees**: Stores employee information

### Key Fields
- `seller_id`: Links employees and roles to specific sellers
- `module_access`: JSON field storing role permissions
- `status`: Active/inactive status for employees and roles

## Installation & Setup

### 1. Run Migrations
```bash
php artisan migrate
```

### 2. Create Default Roles (Optional)
```bash
php artisan seller:create-default-role {seller_id}
```

### 3. Access the System
- **Seller Dashboard**: Navigate to Employee Management section
- **Employee Login**: `/seller/auth/employee/login`

## Usage

### For Sellers
1. **Create Roles**: Go to Custom Role section and create roles with specific permissions
2. **Add Employees**: Go to Employee List and add new employees
3. **Assign Roles**: Assign appropriate roles to employees
4. **Manage Access**: Enable/disable employees as needed

### For Employees
1. **Login**: Use employee login page with email and password
2. **Access Data**: Only see data belonging to the seller who created them
3. **Permissions**: Access only modules assigned to their role

## Security Features

### Data Isolation
- Employees can only access data from their assigned seller
- All queries are automatically filtered by `seller_id`
- Middleware ensures proper access control

### Authentication
- Separate authentication guard for employees
- Session-based authentication
- Proper logout functionality

## Files Created/Modified

### New Files
- `database/migrations/2024_01_01_000001_create_seller_roles_table.php`
- `database/migrations/2024_01_01_000002_create_seller_employees_table.php`
- `app/Model/SellerRole.php`
- `app/Model/SellerEmployee.php`
- `app/Http/Controllers/Seller/SellerRoleController.php`
- `app/Http/Controllers/Seller/SellerEmployeeController.php`
- `app/Http/Controllers/Seller/Auth/SellerEmployeeLoginController.php`
- `app/Http/Middleware/SellerEmployeeMiddleware.php`
- `app/Traits/SellerEmployeeDataFilter.php`
- `app/Console/Commands/CreateDefaultSellerRole.php`
- `resources/views/seller-views/employee/list.blade.php`
- `resources/views/seller-views/employee/add-new.blade.php`
- `resources/views/seller-views/custom-role/create.blade.php`
- `resources/views/seller-views/auth/employee-login.blade.php`

### Modified Files
- `config/auth.php` - Added seller_employee guard
- `app/Http/Kernel.php` - Registered seller_employee middleware
- `routes/seller.php` - Added employee management routes
- `app/Model/Seller.php` - Added employees relationship
- `resources/views/layouts/back-end/partials-seller/_side-bar.blade.php` - Added employee management menu

## Routes

### Employee Management Routes
- `GET /seller/employee/list` - Employee list
- `GET /seller/employee/add-new` - Add new employee
- `POST /seller/employee/add-new` - Store new employee
- `GET /seller/employee/view/{id}` - View employee
- `GET /seller/employee/update/{id}` - Edit employee
- `POST /seller/employee/update/{id}` - Update employee
- `POST /seller/employee/status` - Update employee status

### Role Management Routes
- `GET /seller/custom-role/create` - Role management page
- `POST /seller/custom-role/create` - Store new role
- `GET /seller/custom-role/update/{id}` - Edit role
- `POST /seller/custom-role/update/{id}` - Update role
- `POST /seller/custom-role/employee-role-status` - Update role status
- `POST /seller/custom-role/delete` - Delete role

### Authentication Routes
- `GET /seller/auth/employee/login` - Employee login page
- `POST /seller/auth/employee/login` - Employee login
- `GET /seller/auth/employee/logout` - Employee logout

## Testing

### Create Test Data
1. Create a seller account
2. Run the command to create default roles:
   ```bash
   php artisan seller:create-default-role {seller_id}
   ```
3. Add employees through the seller dashboard
4. Test employee login and data access

## Notes
- All employee data is automatically filtered by seller_id
- Employees cannot access data from other sellers
- The system maintains data integrity and security
- Roles and permissions are flexible and can be customized per seller
