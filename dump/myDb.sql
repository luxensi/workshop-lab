CREATE TABLE models (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
) CHARACTER SET utf8mb4;

SET NAMES utf8mb4;
INSERT INTO models VALUES
    (1, 'Держатель катушки'),
    (2, 'Зажим для кабеля'),
    (3, 'Корпус для ESP32');
