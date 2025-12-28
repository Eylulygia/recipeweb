CREATE DATABASE IF NOT EXISTS foodrecipes
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE foodrecipes;

DROP TABLE IF EXISTS recipes;
DROP TABLE IF EXISTS users;

CREATE TABLE recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    ingredients TEXT NOT NULL,
    steps TEXT NOT NULL,
    prep_time INT DEFAULT 0,
    cook_time INT DEFAULT 0,
    difficulty ENUM('Easy', 'Medium', 'Hard') DEFAULT 'Easy',
    category VARCHAR(120) DEFAULT 'General',
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO recipes (title, description, ingredients, steps, prep_time, cook_time, difficulty, category, image_url)
VALUES
('Lahmacun', 'Crispy Turkish flatbread topped with spiced minced lamb, parsley, and peppers.', "500 g minced lamb\n1 onion, finely diced\n1 green pepper, finely diced\n2 cloves garlic\n2 tbsp pepper paste or tomato paste\n1/2 bunch parsley, chopped\n1 tsp cumin\n1 tsp paprika\nSalt & pepper\n4 flatbread bases or dough rounds", "Make the topping: mix lamb, onion, pepper, garlic, paste, parsley, spices, salt, pepper.\nSpread a thin layer over each dough round.\nBake in a very hot oven (250°C) or pizza stone until edges blister.\nServe with lemon wedges and fresh parsley.", 20, 10, 'Medium', 'Street Food', 'https://upload.wikimedia.org/wikipedia/commons/1/14/Lahmacun.jpg'),

('Baklava', 'Layered filo pastry with pistachios and a light lemon syrup.', "400 g filo pastry\n250 g butter, melted\n300 g ground pistachios\n300 g sugar\n200 ml water\n1 tbsp lemon juice\n1 cinnamon stick (optional)", "Brush a baking pan with butter. Layer filo sheets, brushing butter between every 2–3 sheets.\nSpread pistachios in the middle layer; continue layering filo with butter.\nCut diamonds before baking. Bake at 170°C until golden.\nBoil sugar, water, lemon juice (and cinnamon) for 10 minutes; pour hot syrup over hot baklava.", 25, 45, 'Hard', 'Dessert', 'https://upload.wikimedia.org/wikipedia/commons/5/5c/Baklava_-_Turkish_special%2C_80-pcs.JPG'),

('Menemen', 'Soft-scrambled eggs with tomatoes, peppers, and olive oil.', "4 eggs\n2 medium tomatoes, grated or diced\n2 green peppers, sliced\n1 small onion (optional), diced\n3 tbsp olive oil\nSalt & pepper\nPinch of red pepper flakes", "Warm olive oil in a pan; soften peppers (and onion if using).\nAdd tomatoes and cook until juices reduce.\nSeason, then pour in lightly whisked eggs; stir gently for soft curds.\nFinish with pepper flakes and extra olive oil on top.", 10, 10, 'Easy', 'Breakfast', 'https://upload.wikimedia.org/wikipedia/commons/0/0b/Menemen.JPG'),

('Iskender Kebab', 'Sliced döner meat over pide bread with tomato sauce and browned butter.', "300 g sliced doner meat (or grilled lamb/beef)\n2 cups cubed pide or crusty bread\n2 tbsp butter\n1 cup tomato sauce\n1/2 cup plain yogurt\nSalt & pepper", "Toast bread cubes in a pan or oven.\nWarm tomato sauce with a little butter, season well.\nHeat meat quickly in a pan.\nPlate bread, top with meat, spoon tomato sauce over, drizzle browned butter.\nServe with yogurt on the side.", 15, 15, 'Medium', 'Main', 'https://upload.wikimedia.org/wikipedia/commons/3/39/%C4%B0skender_kebap.jpg'),

('Mercimek Çorbası', 'Creamy Turkish red lentil soup with warm spices and lemon.', "1 cup red lentils, rinsed\n1 onion, chopped\n1 carrot, diced\n1 potato, diced\n1 tbsp tomato paste\n1 tsp cumin\n1 tsp paprika\n2 tbsp olive oil or butter\n6 cups water or broth\nSalt & pepper\nLemon wedges", "Sauté onion, carrot, potato in oil/butter until soft.\nStir in tomato paste and spices for 1 minute.\nAdd lentils and broth; simmer 20–25 minutes until soft.\nBlend for smooth texture, adjust seasoning.\nServe with lemon and a drizzle of paprika butter.", 10, 25, 'Easy', 'Soup', 'https://upload.wikimedia.org/wikipedia/commons/1/1f/Mercimek_%C3%A7orbas%C4%B1.jpg');

INSERT INTO users (name, email, password_hash) VALUES
('Admin', 'admin@example.com', '$2y$12$G6NF3ww87qktk.NeuJg1.esVyOjf0qE4W9aESDqp9wXJ.SdrYSu3K');
