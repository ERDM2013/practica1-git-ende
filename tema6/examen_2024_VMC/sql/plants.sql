create database examen;
use examen;
create table plantas (
	id INT NOT NULL AUTO_INCREMENT,
	nombre VARCHAR(50),
	pais VARCHAR(50),
	familia VARCHAR(50),
	color_flor VARCHAR(50),
	peligro BOOLEAN,
	descubridor VARCHAR(50),
	PRIMARY KEY(id)
);
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Macouns Pore Lichen', 'Indonesia', 'Pertusariaceae', 'Red', false, 'Jacob Lindelof');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Shortleaf Dicranum Moss', 'China', 'Dicranaceae', 'Mauv', true, 'Paquito Lightoller');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Jointed Flatsedge', 'Mauritius', 'Cyperaceae', 'Indigo', true, 'Zelma Beaves');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('El Yunque Colorado', 'Argentina', 'Theaceae', 'Violet', true, 'Selestina Agglio');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Twigrush', 'Norway', 'Cyperaceae', 'Khaki', true, 'Palm Faulkener');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('American Holly', 'China', 'Aquifoliaceae', 'Goldenrod', true, 'Dyanna Reinhard');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Meadow Bistort', 'Colombia', 'Polygonaceae', 'Khaki', true, 'Torey Ranahan');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Silky Horkelia', 'Indonesia', 'Rosaceae', 'Turquoise', true, 'Adlai Palister');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Protoparmelia Lichen', 'China', 'Lecanoraceae', 'Blue', true, 'Duky Parriss');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Stout Phacelia', 'Peru', 'Hydrophyllaceae', 'Teal', false, 'Bettye Prandini');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Indian Tobacco', 'Poland', 'Solanaceae', 'Khaki', true, 'Vevay Notley');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Hawthorn', 'Brazil', 'Rosaceae', 'Purple', false, 'Tris LeEstut');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Hornwort', 'Portugal', 'Poaceae', 'Orange', false, 'Gratia Cordova');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Eared Fescue', 'Indonesia', 'Poaceae', 'Khaki', false, 'Keslie Trustie');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Short Woollyheads', 'Portugal', 'Asteraceae', 'Orange', true, 'Robinet Teissier');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Spiny Chloracantha', 'Russia', 'Asteraceae', 'Fuscia', false, 'Ebony Redhouse');
insert into plantas (nombre, pais, familia, color_flor, peligro, descubridor) values ('Indigo', 'Russia', 'Fabaceae', 'Red', false, 'Christa Ruthen');