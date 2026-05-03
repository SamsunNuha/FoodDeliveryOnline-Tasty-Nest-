USE food_deliveryonline;

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'Chicken Kottu', 'Popular Sri Lankan street food with shredded roti, vegetables, eggs, and spicy chicken', 14.50, 'https://images.unsplash.com/photo-1594212699903-ec8a3eca50f5?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Dinner';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'Beef Kottu', 'Sizzling shredded roti mixed with spicy beef curry, eggs, and fresh veggies', 15.99, 'https://images.unsplash.com/photo-1589302168068-964664d93cb0?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Dinner';
