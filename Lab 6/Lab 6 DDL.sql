CREATE DATABASE Lab6;
USE Lab6;

CREATE TABLE CUSTOMER (
    customer_id INT PRIMARY KEY,
    customer_name VARCHAR(255),
    city VARCHAR(255)
);

CREATE TABLE ORDERS (
    order_id INT PRIMARY KEY,
    order_date DATETIME,
    customer_id INT,
    FOREIGN KEY (customer_id) REFERENCES CUSTOMER(customer_id)
);

CREATE TABLE ITEM (
    item_id INT PRIMARY KEY,
    unit_price DECIMAL(10,2)
);

CREATE TABLE ORDER_ITEM (
    order_id INT,
    item_id INT,
    quantity INT,
    PRIMARY KEY (order_id, item_id),
    FOREIGN KEY (order_id) REFERENCES ORDERS(order_id),
    FOREIGN KEY (item_id) REFERENCES ITEM(item_id)
);

CREATE TABLE WAREHOUSE (
    warehouse_id INT PRIMARY KEY,
    warehouse_city VARCHAR(255)
);

CREATE TABLE SHIPMENT (
    order_id INT,
    warehouse_id INT,
    ship_date DATETIME,
    PRIMARY KEY (order_id, warehouse_id),
    FOREIGN KEY (order_id) REFERENCES ORDERS(order_id),
    FOREIGN KEY (warehouse_id) REFERENCES WAREHOUSE(warehouse_id)
);
