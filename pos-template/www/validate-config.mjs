import fs from 'node:fs';

const file = process.argv[2] ?? 'config.snapshot.json';
const value = JSON.parse(fs.readFileSync(file, 'utf8'));

if (value.schema_version !== 1) throw new Error('schema_version harus 1');
if (!value.store?.name?.trim()) throw new Error('store.name wajib diisi');
if (!Array.isArray(value.categories) || !Array.isArray(value.products) || !Array.isArray(value.cashiers)) {
  throw new Error('categories, products, dan cashiers harus berupa array');
}
for (const category of value.categories) {
  if (!Number.isInteger(category.id) || !category.name?.trim()) {
    throw new Error(`Kategori tidak valid: ${category.id ?? 'tanpa-id'}`);
  }
}
for (const product of value.products) {
  if (!product.name?.trim() || !Number.isInteger(product.price) || product.price < 0 ||
      !Number.isInteger(product.cost_price) || product.cost_price < 0 ||
      !Number.isInteger(product.stock) || product.stock < 0) {
    throw new Error(`Produk tidak valid: ${product.id ?? 'tanpa-id'}`);
  }
}
for (const cashier of value.cashiers) {
  if (!cashier.username?.trim() || !cashier.password_hash?.trim() ||
      typeof cashier.is_super_cashier !== 'boolean' || !Array.isArray(cashier.permissions)) {
    throw new Error(`Kasir tidak valid: ${cashier.username ?? 'tanpa-username'}`);
  }
}
console.log(`Valid: ${value.store.name}; ${value.products.length} produk; ${value.cashiers.length} kasir`);
