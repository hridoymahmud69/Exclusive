// Fails if any project file is TypeScript. Dependencies are ignored.
import { execFileSync } from 'node:child_process';
import { existsSync, readFileSync } from 'node:fs';

const files = execFileSync('git', ['ls-files', '--cached', '--others', '--exclude-standard'], { encoding: 'utf8' })
    .split('\n')
    .filter((file) => file && existsSync(file));

const offenders = files.filter(
    (file) =>
        /\.[cm]?tsx?$/.test(file) ||
        /(^|\/)tsconfig.*\.json$/.test(file) ||
        (file.endsWith('.vue') && /<script[^>]*\blang=["']tsx?["']/.test(readFileSync(file, 'utf8'))),
);

if (offenders.length > 0) {
    console.error(`TypeScript is not allowed in this project:\n${offenders.join('\n')}`);
    process.exit(1);
}

console.log(`No TypeScript in ${files.length} project files.`);
