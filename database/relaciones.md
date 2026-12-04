# Diagrama de la base de datos

Abre la imagen SVG para ver las tablas y sus relaciones con más detalle:

![Diagrama de tablas y relaciones](./relaciones.svg)

`PK` es la clave primaria, `FK` es una clave foránea y `UK` indica un valor único.
Las líneas representan relaciones uno-a-muchos: el lado `1` es el registro padre y
`N` representa los registros relacionados.

Las categorías son compartidas por todos los usuarios. Los presupuestos son únicos
por combinación de usuario y categoría.
