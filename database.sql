CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    artista VARCHAR(100),
    album VARCHAR(100),
    precio DECIMAL(10, 2),
    imagen VARCHAR(255),
    genero VARCHAR(50)
);

INSERT INTO productos (artista, album, precio, imagen, genero) VALUES 
('Iron Maiden', 'The Number of the Beast', 25.00, 'https://via.placeholder.com/300x300/000000/FF0000?text=Iron+Maiden', 'Heavy Metal'),
('The Cure', 'Disintegration', 22.50, 'https://via.placeholder.com/300x300/2c003e/FFFFFF?text=The+Cure', 'Gothic Rock'),
('Black Sabbath', 'Paranoid', 24.00, 'https://via.placeholder.com/300x300/000000/FF0000?text=Black+Sabbath', 'Doom Metal'),
('Bauhaus', 'In the Flat Field', 20.00, 'https://via.placeholder.com/300x300/111111/CCCCCC?text=Bauhaus', 'Post-Punk'),
('Metallica', 'Master of Puppets', 28.00, 'https://via.placeholder.com/300x300/000000/FFFFFF?text=Metallica', 'Thrash Metal');
