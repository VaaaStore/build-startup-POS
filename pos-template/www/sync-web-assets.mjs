import { cpSync, existsSync, mkdirSync, readdirSync, rmSync } from "node:fs";
import { join } from "node:path";

const root = process.cwd();
const target = join(root, "www");
const excluded = new Set(["android", "node_modules", "www", ".git"]);

rmSync(target, { recursive: true, force: true });
mkdirSync(target, { recursive: true });
for (const name of readdirSync(root)) {
  if (!excluded.has(name)) cpSync(join(root, name), join(target, name), { recursive: true });
}
if (!existsSync(join(target, "index.html"))) throw new Error("www/index.html tidak ditemukan");
console.log("Web assets copied to www");