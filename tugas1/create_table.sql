CREATE TABLE city (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(255) NOT NULL,
    provinsi_id INT NOT NULL,
    FOREIGN KEY (provinsi_id) REFERENCES provinsi(id)
);

CREATE TABLE district (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(255) NOT NULL,
    city_id INT NOT NULL,
    FOREIGN KEY (city_id) REFERENCES city(id)
);