CREATE TABLE categories(
    id INTEGER PRIMARY KEY,
);

    name VARCHAR(225) NOT NULL
CREATE TABLE products(
    id INTEGER PRIMARY KEY,
    name VARCHAR(225) NOT NULL,
    category_id INTEGER NOT NULL,
    FOREIGN KEY(category_id) REFERENCES categories(id)
);

INSERT INTO categories(id,name) VALUES
    (1 , 'Fruit'),
    (2, 'Bakery'),
    (3 , 'Dry goods'),
    (4 , ' Vegetable');

INSERT INTO products(id,name,category_id) VALUES
    (1 ,'Grape',1),
    (2, 'Cake',2),
    (3 , 'Rice',3),
    (4 , 'Cucumber',4);