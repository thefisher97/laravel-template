# Board de Modelado (Descripción de Negocio)

Utiliza este espacio para describir tu base de datos en lenguaje natural. 
Una vez que termines, entrega este contenido a tu Asistente de IA junto con las instrucciones de `docs/modeling-master-prompt.md`.

---
## Escribe tu descripción aquí abajo (EJEMPLO):

"Quiero construir un Sistema de Gestión de Inventario para una Tienda de Electrónica.

1. Tabla de Categorías: nombre (único), descripción corta.
2. Tabla de Productos: nombre, código SKU (único e indexado), precio (entero), stock actual, categoría a la que pertenece.
3. Tabla de Proveedores: nombre de la empresa, contacto, teléfono, dirección.
4. Tabla de Compras: fecha de la compra, proveedor que la realizó, total de la compra.
5. Detalle de Compra (Relación): Una compra puede tener muchos productos, y por cada producto registrar la cantidad comprada y el precio de costo.
6. Relación Extra: Un producto puede pertenecer a un proveedor principal.

Reglas de negocio: 
- El stock del producto debe actualizarse cuando se registra una compra.
- No se pueden eliminar categorías que tengan productos asociados."

---
## Notas / Reglas de Negocio:
(Opcional: puedes agregar reglas como "No se pueden borrar citas si ya pasaron", etc.)
