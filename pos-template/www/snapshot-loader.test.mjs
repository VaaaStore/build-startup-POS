import assert from 'node:assert/strict';
import fs from 'node:fs';
import vm from 'node:vm';

const code = fs.readFileSync(new URL('./snapshot-loader.js', import.meta.url), 'utf8');
const context = { globalThis: {}, console };
vm.runInNewContext(code, context);
const { validateSnapshot, normalizeSnapshot, hasPermission } = context.globalThis;
const valid = JSON.parse(fs.readFileSync(new URL('./config.snapshot.example.json', import.meta.url)));

assert.equal(validateSnapshot(valid), valid);
assert.equal(normalizeSnapshot(valid).products[0].cat, 'Minuman');
assert.throws(() => validateSnapshot({ ...valid, schema_version: 2 }), /tidak didukung/);
assert.throws(() => validateSnapshot({ ...valid, products: [{ ...valid.products[0], is_active: 'yes' }] }), /Produk tidak valid/);
assert.throws(() => validateSnapshot({ ...valid, cashiers: [{ ...valid.cashiers[0], is_active: undefined }] }), /Akun kasir tidak valid/);
assert.deepEqual(normalizeSnapshot({ ...valid, categories: [], products: [], cashiers: [] }).products, []);
assert.equal(normalizeSnapshot(valid).cashiers[0].permissions.includes('report.cost'), false);
assert.equal(hasPermission(normalizeSnapshot(valid).cashiers[0], 'transaction.create'), true);
assert.equal(hasPermission({ permissions: [] }, 'report.cost'), false);
assert.equal(normalizeSnapshot({ ...valid, cashiers: [{ ...valid.cashiers[0], is_active: false }] }).cashiers[0].is_active, false);
const normalized = normalizeSnapshot(valid);
assert.equal(normalized.products[0].stock, 10);
assert.equal(normalized.products[0].cost_price, 5000);
assert.equal(normalized.products[0].on, true);
console.log('Snapshot loader tests: PASS');