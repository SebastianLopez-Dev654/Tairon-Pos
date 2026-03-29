# Cómo probar Tairon POS localmente

## Requisito mínimo
Tener PHP instalado.

## Levantar el proyecto
Desde la carpeta:

```bash
cd "C:\Users\ariel\.openclaw\workspace\Tairon POS"
php -S localhost:8000 -t public
```

## Probar interfaz local
Abre:

- http://localhost:8000/app.php?module=dashboard
- http://localhost:8000/app.php?module=products
- http://localhost:8000/app.php?module=customers
- http://localhost:8000/app.php?module=sales
- http://localhost:8000/app.php?module=inventories
- http://localhost:8000/app.php?module=credits

## Qué puedes hacer ya
- ver dashboard local
- crear productos
- eliminar productos
- crear clientes
- eliminar clientes
- consultar datos mock de ventas, inventario y créditos
- probar endpoints tipo API

## Endpoints API mock
- http://localhost:8000/?path=health
- http://localhost:8000/?path=dashboard
- http://localhost:8000/?path=products
- http://localhost:8000/?path=customers
- http://localhost:8000/?path=sales
- http://localhost:8000/?path=inventories
- http://localhost:8000/?path=cash
- http://localhost:8000/?path=credits
- http://localhost:8000/?path=purchases
- http://localhost:8000/?path=settings
- http://localhost:8000/?path=history

## Persistencia actual
Los cambios se guardan en JSON dentro de:

- `storage/app/mock/products.json`
- `storage/app/mock/customers.json`

## Estado actual
Listo para pruebas locales sin base de datos.
Siguiente fase: lógica real de ventas, inventario automático, caja y créditos.
