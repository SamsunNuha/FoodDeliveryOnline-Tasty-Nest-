USE food_deliveryonline;

-- ==========================================
-- EXTRA BREAKFAST (2 items)
-- ==========================================
INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Breakfast Burrito', 'Scrambled eggs, sausage, and cheese wrapped in a flour tortilla', 8.50, 'https://images.unsplash.com/photo-1626804475297-4160aeea1aab?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Breakfast';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Oatmeal with Berries', 'Warm oatmeal topped with fresh mixed berries and honey', 6.50, 'https://images.unsplash.com/photo-1517673132405-a56a62b18caf?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Breakfast';

-- ==========================================
-- EXTRA LUNCH (2 items)
-- ==========================================
INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Chicken Caesar Wrap', 'Grilled chicken, romaine lettuce, and Caesar dressing in a wrap', 10.99, 'https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Lunch';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Vegetarian Bowl', 'Quinoa, roasted vegetables, and tahini dressing', 11.50, 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Lunch';

-- ==========================================
-- EXTRA DINNER (2 items)
-- ==========================================
INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Shrimp Scampi', 'Garlic butter shrimp over linguine pasta', 22.00, 'https://images.unsplash.com/photo-1559929285-b1a998816f5c?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Dinner';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'BBQ Pork Ribs', 'Slow-cooked ribs with smoky BBQ sauce and coleslaw', 28.50, 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Dinner';

-- ==========================================
-- EXTRA JUICES & BEVERAGES (2 items)
-- ==========================================
INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Iced Matcha Latte', 'Premium Japanese matcha with cold milk and ice', 6.50, 'https://images.unsplash.com/photo-1515823662972-da6a2e4d3002?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Juices & Beverages';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Watermelon Slush', 'Blended fresh watermelon with a hint of mint', 5.00, 'https://images.unsplash.com/photo-1589146193798-293e50b1eb1a?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Juices & Beverages';

-- ==========================================
-- EXTRA EVENING SNACKS (2 items)
-- ==========================================
INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Garlic Bread', 'Toasted baguette slices with garlic butter and herbs', 4.99, 'https://images.unsplash.com/photo-1573140247632-f8fd74997d5c?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Evening Snacks';

INSERT INTO menu_items (restaurant_id, category_id, name, description, price, image) 
SELECT 999, id, 'Chicken Nuggets', 'Crispy golden chicken nuggets with dipping sauce', 6.50, 'https://images.unsplash.com/photo-1562967914-01efa7e87832?auto=format&fit=crop&w=500&q=60' FROM categories WHERE name='Evening Snacks';
