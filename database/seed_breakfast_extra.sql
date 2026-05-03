USE food_deliveryonline;

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'Barota', 'Flaky, layered Sri Lankan flatbread served hot and fresh (2 pieces)', 3.00, 'https://images.unsplash.com/photo-1626132646549-05244585189f?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Breakfast';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'Soft Idly', 'Steam-cooked soft rice cakes served with sambar and chutney (4 pieces)', 4.50, 'https://images.unsplash.com/photo-1589301760014-d929f3979dbc?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Breakfast';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'String Hoppers', 'Delicate steamed rice flour noodles served with spicy chicken curry and coconut sambol', 8.99, 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Breakfast';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'Shawarma', 'Savory chicken shawarma wrap with fresh salad and garlic sauce', 7.50, 'https://images.unsplash.com/photo-1561651823-34fed022540e?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Breakfast';
