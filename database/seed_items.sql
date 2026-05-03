USE food_deliveryonline;

-- Create a Master Vendor
INSERT IGNORE INTO users (id, name, email, password, role) VALUES 
(999, 'Master Chef', 'chef@gourmet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'vendor');

-- Create a Master Restaurant
INSERT IGNORE INTO restaurants (id, vendor_id, name, description, address, image, rating) VALUES 
(999, 999, 'The Grand Kitchen', 'Premium multi-cuisine restaurant serving all day meals.', '123 Gourmet Ave', 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60', 4.9);

-- Clear existing items for this restaurant to avoid duplicates if run multiple times
DELETE FROM menu_items WHERE restaurant_id = 999;

-- ==========================================
-- BREAKFAST (6 items)
-- ==========================================
INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Classic Pancakes', 'Fluffy pancakes with maple syrup and butter', 8.99, 'https://images.unsplash.com/photo-1528207776546-384cb1119b27?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Breakfast';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Avocado Toast', 'Smashed avocado on sourdough bread with poached egg', 10.50, 'https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Breakfast';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'bread toast', 'Bacon, eggs, sausage, beans, and toast', 14.99, 'https://images.unsplash.com/photo-1533089860892-a7c6f0a88666?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Breakfast';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'French Omelette', 'Cheese and mushroom folded omelette', 9.50, 'https://images.unsplash.com/photo-1510693206972-df098062cb71?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Breakfast';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Acai Bowl', 'Fresh berries, granola, and honey over acai puree', 11.00, 'https://images.unsplash.com/photo-1590301157890-4810ed35a4d7?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Breakfast';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Belgian Waffles', 'Crispy waffles with fresh strawberries and whipped cream', 9.99, 'https://images.unsplash.com/photo-1562376552-0d160a2f9f77?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Breakfast';

-- ==========================================
-- LUNCH (6 items)
-- ==========================================
INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Grilled Chicken Salad', 'Fresh greens, grilled chicken, and vinaigrette dressing', 12.99, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Lunch';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Classic Cheeseburger', 'Angus beef patty, cheddar cheese, lettuce, and tomato', 13.50, 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Lunch';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Margherita Pizza', 'Wood-fired pizza with fresh basil and mozzarella', 15.00, 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Lunch';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Chicken Sandwich', 'Triple decker sandwich with chicken, bacon, and mayo', 11.99, 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Lunch';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Pasta', 'Penne pasta with fresh basil pesto and parmesan', 14.50, 'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Lunch';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Beef Tacos', 'Three soft shell tacos with seasoned beef and salsa', 10.99, 'https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Lunch';

-- ==========================================
-- DINNER (6 items)
-- ==========================================
INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Grilled Ribeye Steak', '12oz prime ribeye with mashed potatoes and asparagus', 34.99, 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Dinner';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Salmon Fillet', 'Pan-seared salmon with lemon butter sauce and veggies', 24.50, 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Dinner';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Spaghetti Bolognese', 'Traditional Italian pasta with rich meat sauce', 18.99, 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Dinner';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Butter Chicken', 'Creamy Indian butter chicken served with garlic naan', 20.00, 'https://images.unsplash.com/photo-1588166524941-3bf61a9c41db?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Dinner';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Lobster Tail', 'Grilled lobster tail with garlic herb butter', 45.00, 'https://images.unsplash.com/photo-1559742811-822873691df8?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Dinner';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Vegetable Stir Fry', 'Mixed vegetables wok-tossed in savory soy ginger sauce', 16.50, 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Dinner';

-- ==========================================
-- JUICES & BEVERAGES (6 items)
-- ==========================================
INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Fresh Orange Juice', 'Squeezed to order 100% fresh oranges', 4.99, 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Juices & Beverages';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Iced Latte', 'Cold brewed espresso with milk and ice', 5.50, 'https://images.unsplash.com/photo-1461023058943-0708ce46a2a0?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Juices & Beverages';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Strawberry Smoothie', 'Blended fresh strawberries, yogurt, and honey', 6.00, 'https://images.unsplash.com/photo-1553530666-ba11a7dd0fbc?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Juices & Beverages';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Mango Lassi', 'Traditional Indian yogurt-based mango drink', 5.99, 'https://images.unsplash.com/photo-1546171753-97d7676e4602?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Juices & Beverages';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Green Detox Juice', 'Spinach, cucumber, apple, and celery blend', 7.50, 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Juices & Beverages';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Classic Lemonade', 'Sweet and tart refreshing lemonade', 3.99, 'https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Juices & Beverages';

-- ==========================================
-- EVENING SNACKS (6 items)
-- ==========================================
INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'French Fries', 'Crispy golden potato fries with sea salt', 4.50, 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Evening Snacks';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Chicken Wings', 'Spicy buffalo wings with blue cheese dip', 8.99, 'https://images.unsplash.com/photo-1569691899455-88464f6d331c?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Evening Snacks';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Onion Rings', 'Beer-battered crispy thick-cut onion rings', 5.50, 'https://images.unsplash.com/photo-1639024471283-03518883512d?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Evening Snacks';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Nachos Supreme', 'Tortilla chips with melted cheese, jalapeños, and salsa', 9.50, 'https://images.unsplash.com/photo-1513456852971-30c0b8199d4d?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Evening Snacks';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Mozzarella Sticks', 'Fried breaded mozzarella with marinara sauce', 6.99, 'https://images.unsplash.com/photo-1531749668029-2db88e4276c7?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Evening Snacks';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Spring Rolls', 'Crispy vegetable spring rolls with sweet chili sauce', 5.99, 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Evening Snacks';
