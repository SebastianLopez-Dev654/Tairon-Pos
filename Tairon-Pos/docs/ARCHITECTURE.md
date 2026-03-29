# Arquitectura Tairon POS

## Stack objetivo
- Backend: Laravel
- Frontend: React
- API centralizada
- Lógica concentrada en backend

## Reglas principales
1. Estructura primero
2. Backend manda
3. No editar históricos directamente
4. Relaciones padre -> hijo
5. Inventario se mueve, no se edita arbitrariamente
6. Créditos llevan historial por pagos
7. Operaciones críticas deben usar transacciones

## Relaciones
- Sale -> SaleDetail
- Purchase -> PurchaseDetail
- Credit -> Payment

## Módulos
### Core
- sales
- sale_details

### Inventario
- inventories
- inventory_movements

### Clientes
- customers

### Productos
- products

### Caja
- cash_sessions
- cash_movements

### Compras
- suppliers
- purchases
- purchase_details

### Créditos
- credits
- payments

### Configuración
- settings

### Historial
- history
