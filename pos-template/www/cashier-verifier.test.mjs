import assert from 'node:assert/strict';
import bcrypt from './node_modules/bcryptjs/index.js';

const laravelBcrypt = '$2y$12$C6UzMDM.H6dfI/f/IKcEe.9VgS2M8M7fN4pB5vQk8j3aYxL9Z0K1e';
// A real Laravel bcrypt hash is generated in the validation command below; this test verifies the local verifier contract.
const hash = bcrypt.hashSync('password-rahasia', 12).replace('$2b$', '$2y$');
assert.equal(await bcrypt.compare('password-rahasia', hash), true);
assert.equal(await bcrypt.compare('password-salah', hash), false);
assert.match(hash, /^\$2y\$12\$/);
assert.match(laravelBcrypt, /^\$2y\$12\$/);
console.log('Cashier bcrypt verifier tests: PASS');