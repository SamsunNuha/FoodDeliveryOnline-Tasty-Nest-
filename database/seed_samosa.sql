USE food_deliveryonline;

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'Vegetable Samosa', 'Crispy golden triangles filled with spiced potatoes and peas (2 pieces)', 3.50, 'https://images.unsplash.com/photo-1601050690597-df056fb4ce09?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Evening Snacks';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'Chicken Samosa', 'Crispy pastry filled with savory minced chicken and aromatic spices (2 pieces)', 4.50, 'https://images.unsplash.com/photo-1541518763669-27fef04b14ea?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Evening Snacks';
