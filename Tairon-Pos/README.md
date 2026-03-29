# Tairon POS

Base de trabajo del proyecto **Tairon POS**.

## Estado actual
Esqueleto manual tipo Laravel preparado para trabajar localmente **sin base de datos** y con **datos ficticios**.

## Objetivo
Construir un POS modular, escalable y profesional con backend centralizado en Laravel y frontend React como capa visual.

## Principios respetados
- Estructura primero
- Backend manda
- Sin lógica pesada aún
- Sin base de datos por ahora
- Sin implementar todavía `document` en customers
- Sin implementar todavía `reference` en credits

## Módulos base
- sales
- sale_details
- inventories
- inventory_movements
- customers
- products
- cash_sessions
- cash_movements
- suppliers
- purchases
- purchase_details
- credits
- payments
- settings
- history

## Estructura incluida
- `app/Models`
- `app/Services`
- `app/Repositories`
- `app/Http/Controllers/Api`
- `routes/api.php`
- `storage/app/mock`
- `docs/`

## Siguiente fase
1. ventas completas
2. inventario automático
3. caja
4. créditos
