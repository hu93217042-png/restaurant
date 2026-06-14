<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Table;
use App\Models\Reservation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        User::create([
            'name' => 'Manager',
            'email' => 'manager@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);
        User::create([
            'name' => 'Staff Member',
            'email' => 'staff@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        // Categories
        $categories = [
            ['name' => 'Appetizers', 'description' => 'Start your meal right', 'icon' => 'bi-egg-fried', 'sort_order' => 1],
            ['name' => 'Main Courses', 'description' => 'Hearty main dishes', 'icon' => 'bi-cup-hot', 'sort_order' => 2],
            ['name' => 'Grills & BBQ', 'description' => 'Flame-grilled specialties', 'icon' => 'bi-fire', 'sort_order' => 3],
            ['name' => 'Salads', 'description' => 'Fresh and healthy', 'icon' => 'bi-leaf', 'sort_order' => 4],
            ['name' => 'Pasta & Rice', 'description' => 'Italian & Asian dishes', 'icon' => 'bi-bowl', 'sort_order' => 5],
            ['name' => 'Soups', 'description' => 'Warm and comforting', 'icon' => 'bi-cup', 'sort_order' => 6],
            ['name' => 'Desserts', 'description' => 'Sweet endings', 'icon' => 'bi-cake', 'sort_order' => 7],
            ['name' => 'Drinks', 'description' => 'Refreshing beverages', 'icon' => 'bi-cup-straw', 'sort_order' => 8],
            ['name' => 'Special Offers', 'description' => 'Today\'s specials', 'icon' => 'bi-star', 'sort_order' => 9],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Menu Items
        $menuItems = [
            // Appetizers
            ['category_id' => 1, 'name' => 'Crispy Spring Rolls', 'description' => 'Golden crispy rolls filled with vegetables and glass noodles', 'price' => 8.99, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 10, 'calories' => 280],
            ['category_id' => 1, 'name' => 'Bruschetta', 'description' => 'Toasted bread topped with fresh tomatoes, garlic, and basil', 'price' => 7.50, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 8, 'calories' => 220],
            ['category_id' => 1, 'name' => 'Chicken Wings', 'description' => 'Crispy wings with your choice of sauce', 'price' => 12.99, 'status' => 'available', 'is_featured' => true, 'preparation_time' => 15, 'calories' => 450],
            ['category_id' => 1, 'name' => 'Calamari Fritti', 'description' => 'Lightly breaded fried squid with marinara sauce', 'price' => 11.50, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 12, 'calories' => 380],
            // Main Courses
            ['category_id' => 2, 'name' => 'Grilled Salmon', 'description' => 'Atlantic salmon with lemon butter sauce and seasonal vegetables', 'price' => 24.99, 'status' => 'available', 'is_featured' => true, 'preparation_time' => 20, 'calories' => 520],
            ['category_id' => 2, 'name' => 'Chicken Parmesan', 'description' => 'Breaded chicken breast with marinara and melted mozzarella', 'price' => 18.99, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 18, 'calories' => 680],
            ['category_id' => 2, 'name' => 'Beef Wellington', 'description' => 'Premium beef fillet wrapped in puff pastry with mushroom duxelles', 'price' => 38.99, 'status' => 'available', 'is_featured' => true, 'preparation_time' => 35, 'calories' => 720],
            ['category_id' => 2, 'name' => 'Vegetable Stir Fry', 'description' => 'Seasonal vegetables wok-tossed in garlic sauce', 'price' => 14.99, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 12, 'calories' => 320],
            // Grills
            ['category_id' => 3, 'name' => 'Ribeye Steak (300g)', 'description' => 'Premium US beef ribeye with choice of sides', 'price' => 42.99, 'status' => 'available', 'is_featured' => true, 'preparation_time' => 25, 'calories' => 850],
            ['category_id' => 3, 'name' => 'BBQ Lamb Chops', 'description' => 'Marinated lamb chops with rosemary and garlic', 'price' => 32.99, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 22, 'calories' => 680],
            ['category_id' => 3, 'name' => 'Mixed Grill Platter', 'description' => 'Assorted grilled meats for sharing', 'price' => 54.99, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 30, 'calories' => 1200],
            // Pasta
            ['category_id' => 5, 'name' => 'Spaghetti Carbonara', 'description' => 'Classic Italian pasta with egg, pecorino and guanciale', 'price' => 16.99, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 15, 'calories' => 620],
            ['category_id' => 5, 'name' => 'Penne Arrabiata', 'description' => 'Spicy tomato sauce with fresh chili and garlic', 'price' => 14.50, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 12, 'calories' => 480],
            ['category_id' => 5, 'name' => 'Seafood Risotto', 'description' => 'Creamy Arborio rice with mixed seafood', 'price' => 22.99, 'status' => 'available', 'is_featured' => true, 'preparation_time' => 25, 'calories' => 580],
            // Desserts
            ['category_id' => 7, 'name' => 'Tiramisu', 'description' => 'Classic Italian dessert with mascarpone and coffee', 'price' => 8.99, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 5, 'calories' => 420],
            ['category_id' => 7, 'name' => 'Chocolate Lava Cake', 'description' => 'Warm chocolate cake with molten center and vanilla ice cream', 'price' => 9.99, 'status' => 'available', 'is_featured' => true, 'preparation_time' => 12, 'calories' => 560],
            ['category_id' => 7, 'name' => 'Crème Brûlée', 'description' => 'Rich vanilla custard with caramelized sugar crust', 'price' => 8.50, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 5, 'calories' => 380],
            // Drinks
            ['category_id' => 8, 'name' => 'Fresh Orange Juice', 'description' => 'Freshly squeezed orange juice', 'price' => 4.99, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 3, 'calories' => 110],
            ['category_id' => 8, 'name' => 'Sparkling Water', 'description' => 'Chilled sparkling mineral water', 'price' => 2.99, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 1, 'calories' => 0],
            ['category_id' => 8, 'name' => 'Mango Smoothie', 'description' => 'Fresh mango blended with yogurt and honey', 'price' => 6.99, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 5, 'calories' => 220],
            ['category_id' => 8, 'name' => 'Espresso', 'description' => 'Rich Italian espresso', 'price' => 3.50, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 3, 'calories' => 5],
            ['category_id' => 8, 'name' => 'Cappuccino', 'description' => 'Espresso with steamed milk foam', 'price' => 4.50, 'status' => 'available', 'is_featured' => false, 'preparation_time' => 4, 'calories' => 120],
        ];

        foreach ($menuItems as $item) {
            MenuItem::create($item);
        }

        // Tables
        $tableData = [
            ['table_number' => 'T01', 'capacity' => 2, 'status' => 'available', 'location' => 'Window'],
            ['table_number' => 'T02', 'capacity' => 2, 'status' => 'available', 'location' => 'Window'],
            ['table_number' => 'T03', 'capacity' => 4, 'status' => 'available', 'location' => 'Center'],
            ['table_number' => 'T04', 'capacity' => 4, 'status' => 'occupied', 'location' => 'Center'],
            ['table_number' => 'T05', 'capacity' => 4, 'status' => 'reserved', 'location' => 'Center'],
            ['table_number' => 'T06', 'capacity' => 6, 'status' => 'available', 'location' => 'Terrace'],
            ['table_number' => 'T07', 'capacity' => 6, 'status' => 'available', 'location' => 'Terrace'],
            ['table_number' => 'T08', 'capacity' => 8, 'status' => 'available', 'location' => 'Private Room'],
            ['table_number' => 'T09', 'capacity' => 8, 'status' => 'available', 'location' => 'Private Room'],
            ['table_number' => 'T10', 'capacity' => 10, 'status' => 'available', 'location' => 'Banquet Hall'],
            ['table_number' => 'B01', 'capacity' => 1, 'status' => 'available', 'location' => 'Bar'],
            ['table_number' => 'B02', 'capacity' => 1, 'status' => 'available', 'location' => 'Bar'],
        ];

        foreach ($tableData as $table) {
            Table::create($table);
        }

        // Customers
        $customers = [
            ['full_name' => 'Ahmed Al-Rashid', 'phone' => '+970-599-123456', 'email' => 'ahmed@example.com', 'address' => 'Nablus, West Bank'],
            ['full_name' => 'Sarah Johnson', 'phone' => '+1-555-0101', 'email' => 'sarah@example.com', 'address' => '123 Main St'],
            ['full_name' => 'Mohammed Hassan', 'phone' => '+970-597-234567', 'email' => 'mohammed@example.com', 'address' => 'Ramallah, West Bank'],
            ['full_name' => 'Emily Chen', 'phone' => '+1-555-0202', 'email' => 'emily@example.com', 'address' => '456 Oak Ave'],
            ['full_name' => 'Yusuf Al-Khalidi', 'phone' => '+970-595-345678', 'email' => 'yusuf@example.com', 'address' => 'Jerusalem'],
            ['full_name' => 'Maria Gonzalez', 'phone' => '+1-555-0303', 'email' => 'maria@example.com', 'address' => '789 Pine Rd'],
            ['full_name' => 'David Williams', 'phone' => '+1-555-0404', 'email' => 'david@example.com', 'address' => '321 Elm St'],
            ['full_name' => 'Fatima Nasser', 'phone' => '+970-598-456789', 'email' => 'fatima@example.com', 'address' => 'Hebron, West Bank'],
            ['full_name' => 'James Brown', 'phone' => '+1-555-0505', 'email' => 'james@example.com', 'address' => '654 Maple Dr'],
            ['full_name' => 'Layla Mahmoud', 'phone' => '+970-596-567890', 'email' => 'layla@example.com', 'address' => 'Bethlehem, West Bank'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        // Employees
        $employees = [
            ['name' => 'Khalid Darwish', 'email' => 'khalid@restaurant.com', 'phone' => '+970-599-111111', 'role' => 'manager', 'salary' => 3500, 'hire_date' => '2020-01-15', 'status' => 'active'],
            ['name' => 'Omar Saleh', 'email' => 'omar@restaurant.com', 'phone' => '+970-598-222222', 'role' => 'chef', 'salary' => 3000, 'hire_date' => '2020-03-01', 'status' => 'active'],
            ['name' => 'Nour Haddad', 'email' => 'nour@restaurant.com', 'phone' => '+970-597-333333', 'role' => 'waiter', 'salary' => 1800, 'hire_date' => '2021-06-01', 'status' => 'active'],
            ['name' => 'Rania Jaber', 'email' => 'rania@restaurant.com', 'phone' => '+970-596-444444', 'role' => 'waiter', 'salary' => 1800, 'hire_date' => '2021-09-15', 'status' => 'active'],
            ['name' => 'Tariq Awad', 'email' => 'tariq@restaurant.com', 'phone' => '+970-595-555555', 'role' => 'cashier', 'salary' => 2000, 'hire_date' => '2022-01-10', 'status' => 'active'],
            ['name' => 'Hana Zaki', 'email' => 'hana@restaurant.com', 'phone' => '+970-594-666666', 'role' => 'host', 'salary' => 1700, 'hire_date' => '2022-05-20', 'status' => 'active'],
            ['name' => 'Samir Khoury', 'email' => 'samir@restaurant.com', 'phone' => '+970-593-777777', 'role' => 'chef', 'salary' => 2800, 'hire_date' => '2021-11-01', 'status' => 'active'],
            ['name' => 'Dina Atallah', 'email' => 'dina@restaurant.com', 'phone' => '+970-592-888888', 'role' => 'waiter', 'salary' => 1800, 'hire_date' => '2023-02-14', 'status' => 'active'],
        ];

        foreach ($employees as $emp) {
            Employee::create($emp);
        }

        // Reservations
        Reservation::create(['customer_id' => 1, 'table_id' => 3, 'reservation_date' => today(), 'reservation_time' => '12:00:00', 'party_size' => 3, 'status' => 'confirmed']);
        Reservation::create(['customer_id' => 2, 'table_id' => 6, 'reservation_date' => today(), 'reservation_time' => '14:00:00', 'party_size' => 5, 'status' => 'pending']);
        Reservation::create(['customer_id' => 3, 'table_id' => 8, 'reservation_date' => today()->addDays(1), 'reservation_time' => '19:00:00', 'party_size' => 7, 'status' => 'confirmed', 'special_requests' => 'Birthday celebration']);
        Reservation::create(['customer_id' => 4, 'table_id' => 1, 'reservation_date' => today()->addDays(2), 'reservation_time' => '13:00:00', 'party_size' => 2, 'status' => 'pending']);
        Reservation::create(['customer_id' => 5, 'table_id' => 9, 'reservation_date' => today()->addDays(3), 'reservation_time' => '20:00:00', 'party_size' => 8, 'status' => 'confirmed']);

        // Orders
        $order1 = Order::create([
            'order_number' => 'ORD-' . date('Ymd') . '-0001',
            'customer_id' => 1,
            'table_id' => 4,
            'user_id' => 1,
            'status' => 'delivered',
            'payment_method' => 'card',
            'payment_status' => 'paid',
            'discount' => 5,
            'total_price' => 0,
            'tax' => 0,
            'final_price' => 0,
        ]);
        OrderItem::create(['order_id' => $order1->id, 'menu_item_id' => 1, 'quantity' => 2, 'price' => 8.99]);
        OrderItem::create(['order_id' => $order1->id, 'menu_item_id' => 5, 'quantity' => 1, 'price' => 24.99]);
        OrderItem::create(['order_id' => $order1->id, 'menu_item_id' => 15, 'quantity' => 2, 'price' => 8.99]);
        $order1->calculateTotal();

        $order2 = Order::create([
            'order_number' => 'ORD-' . date('Ymd') . '-0002',
            'customer_id' => 2,
            'table_id' => 4,
            'user_id' => 1,
            'status' => 'preparing',
            'payment_method' => 'cash',
            'payment_status' => 'pending',
            'discount' => 0,
            'total_price' => 0,
            'tax' => 0,
            'final_price' => 0,
        ]);
        OrderItem::create(['order_id' => $order2->id, 'menu_item_id' => 9, 'quantity' => 1, 'price' => 42.99]);
        OrderItem::create(['order_id' => $order2->id, 'menu_item_id' => 20, 'quantity' => 2, 'price' => 6.99]);
        $order2->calculateTotal();
    }
}
