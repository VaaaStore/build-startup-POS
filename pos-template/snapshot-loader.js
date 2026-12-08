"use strict";
/* Snapshot v1: validator runtime tanpa dependency eksternal. */
const SNAPSHOT_SCHEMA_VERSION = 1;
const snapshotString = (v, name, max = 1000) => {
  if (typeof v !== "string" || v.length > max) throw new Error(`${name} tidak valid`);
  return v;
};
function validateSnapshot(value) {
  if (!value || typeof value !== "object" || Array.isArray(value)) throw new Error("Snapshot bukan objek JSON");
  if (value.schema_version !== SNAPSHOT_SCHEMA_VERSION) throw new Error(`Versi snapshot tidak didukung: ${value.schema_version ?? "kosong"}`);
  if (!value.store || typeof value.store !== "object" || !snapshotString(value.store.name, "store.name", 255).trim()) throw new Error("store.name wajib diisi");
  for (const key of ["categories", "products", "cashiers"]) if (!Array.isArray(value[key])) throw new Error(`${key} harus berupa array`);
  const ids = new Set();
  value.categories.forEach(c => {
    if (!Number.isInteger(c?.id) || ids.has(c.id)) throw new Error("Kategori memiliki id tidak valid atau duplikat");
    ids.add(c.id); snapshotString(c.name, "category.name", 255);
  });
  value.products.forEach(p => {
    if (!p || !snapshotString(p.name, "product.name", 255).trim() || !Number.isInteger(p.price) || p.price < 0 ||
      !Number.isInteger(p.cost_price) || p.cost_price < 0 || !Number.isInteger(p.stock) || p.stock < 0 ||
      typeof p.is_active !== "boolean") throw new Error(`Produk tidak valid: ${p?.id ?? "tanpa-id"}`);
    if (p.category_id !== null && p.category_id !== undefined && !ids.has(p.category_id)) throw new Error("Kategori produk tidak ditemukan");
    if (p.barcode !== null && p.barcode !== undefined) snapshotString(p.barcode, "product.barcode", 100);
    if (p.image_path !== null && p.image_path !== undefined) snapshotString(p.image_path, "product.image_path", 1000);
  });
  value.cashiers.forEach(c => {
    if (!c || !snapshotString(c.username, "cashier.username", 255).trim() || !snapshotString(c.password_hash, "cashier.password_hash").trim() ||
      typeof c.is_active !== "boolean" || typeof c.is_super_cashier !== "boolean" || !Array.isArray(c.permissions) || c.permissions.some(p => typeof p !== "string" || p.length > 100)) throw new Error("Akun kasir tidak valid");
  });
  return value;
}
function normalizeSnapshot(value) {
  validateSnapshot(value);
  const cats = new Map(value.categories.map(c => [c.id, c.name]));
  return {
    name: value.store.name, addr: value.store.address || "", tel: value.store.phone || "", foot: value.store.receipt_footer || "",
    qrisStr: value.store.qris_string || null, qris: null, snapshotVersion: value.schema_version,
    cashiers: value.cashiers.map(c => ({ username: c.username, password_hash: c.password_hash, is_active: c.is_active !== false, is_super_cashier: c.is_super_cashier, permissions: [...c.permissions] })),
    products: value.products.map(p => ({ id: String(p.id), name: p.name, price: p.price, cost_price: p.cost_price, stock: p.stock, barcode: p.barcode || null, image_path: p.image_path || null, cat: cats.get(p.category_id) || "", on: p.is_active }))
  };
}
const hasPermission = (cashier, permission) => Boolean(cashier && (cashier.permissions || []).includes(permission));
if (typeof globalThis !== "undefined") Object.assign(globalThis, { SNAPSHOT_SCHEMA_VERSION, validateSnapshot, normalizeSnapshot, hasPermission });