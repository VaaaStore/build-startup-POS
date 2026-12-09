import assert from 'node:assert/strict';
import { closeSession, openSession, refund, report } from './pos-domain.mjs';

const tx = [{ id: 1, t: 100, m: 'Tunai', total: 1000, session_id: 's1', status: 'completed', items: [{ q: 2, c: 200 }] }, { id: 2, t: 110, m: 'QRIS', total: 500, session_id: 's1', status: 'completed', items: [{ q: 1, c: 100 }] }];
assert.deepEqual(report(tx, 0, 200, 's1'), { transactions: 2, sales: 1500, cash: 1000, qris: 500, cogs: 500, grossProfit: 1000 });
const s = openSession('s1', 5000, 0);
assert.equal(closeSession(s, tx, 6000, 200).difference, 0);
assert.equal(refund(tx[0], 'Salah input').status, 'refunded');
assert.throws(() => refund({ ...tx[0], status: 'refunded' }, 'x'), /sudah dibatalkan/);
console.log('POS domain tests: PASS');