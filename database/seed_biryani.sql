USE food_deliveryonline;

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'Chicken Biryani', 'Aromatic basmati rice cooked with tender chicken and authentic spices', 16.99, 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Lunch';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'Mutton Biryani', 'Rich and flavorful slow-cooked mutton biryani with traditional spices', 18.50, 'https://images.unsplash.com/photo-1589302168068-964664d93cb0?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Lunch';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'Veg Biryani', 'Fragrant rice layered with mixed vegetables, herbs, and mild spices', 12.00, 'https://images.unsplash.com/photo-1631515243349-e0cb75fb8d3a?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Lunch';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'White Rice', 'Steamed fluffy white basmati rice', 4.50, 'https://images.unsplash.com/photo-1516684732162-798a0062be99?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Lunch';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'Egg Biryani', 'Delicious spiced rice topped with boiled eggs and fried onions', 13.50, 'https://images.unsplash.com/photo-1645177628172-a94c1f96e6db?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Lunch';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image)
SELECT 999, id, 'Fish Biryani', 'Exquisite seafood biryani made with fresh fish and aromatic herbs', 17.50, 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=500&q=60' 
FROM categories WHERE name='Lunch';
