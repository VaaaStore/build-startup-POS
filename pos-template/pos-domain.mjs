export function completedTransactions(transactions, sessionId = null) {
  return transactions.filter(t => t.status !== 'refunded' && t.status !== 'voided' && (!sessionId || t.session_id === sessionId));
}

export function report(transactions, from, to, sessionId = null) {
  const rows = completedTransactions(transactions, sessionId).filter(t => t.t >= from && t.t < to);
  const sales = rows.reduce((x, t) => x + t.total, 0);
  const cash = rows.filter(t => t.m === 'Tunai').reduce((x, t) => x + t.total, 0);
  const qris = rows.filter(t => t.m === 'QRIS').reduce((x, t) => x + t.total, 0);
  const cogs = rows.reduce((x, t) => x + t.items.reduce((y, i) => y + i.q * (i.c ?? 0), 0), 0);
  return { transactions: rows.length, sales, cash, qris, cogs, grossProfit: sales - cogs };
}

export function openSession(id, openingCash, at = Date.now()) {
  if (!id || !Number.isInteger(openingCash) || openingCash < 0) throw new Error('Sesi kas tidak valid');
  return { id, openingCash, openedAt: at, status: 'open', closedAt: null, countedCash: null, difference: null };
}

export function closeSession(session, transactions, countedCash, at = Date.now()) {
  if (!session || session.status !== 'open' || !Number.isInteger(countedCash) || countedCash < 0) throw new Error('Penutupan kas tidak valid');
  const r = report(transactions, session.openedAt, at + 1, session.id);
  return { ...session, status: 'closed', closedAt: at, countedCash, expectedCash: session.openingCash + r.cash, difference: countedCash - session.openingCash - r.cash };
}

export function refund(transaction, reason, at = Date.now()) {
  if (!transaction || transaction.status === 'refunded' || transaction.status === 'voided') throw new Error('Transaksi sudah dibatalkan');
  if (typeof reason !== 'string' || !reason.trim()) throw new Error('Alasan wajib diisi');
  return { ...transaction, status: 'refunded', refundReason: reason.trim(), refundedAt: at };
}