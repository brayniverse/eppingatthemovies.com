/**
 * Renders every poll composition (Poll-<id>-Story|Feed|Results) to out/polls/<id>/<format>.png.
 * Poll ids come from `remotion compositions`, so new polls in src/polls/polls.ts are picked up automatically.
 */
import { execFileSync } from 'node:child_process';

const remotion = (args) => execFileSync('npx', ['remotion', ...args], { encoding: 'utf8', stdio: ['ignore', 'pipe', 'inherit'] });

const ids = remotion(['compositions', '--quiet'])
    .split(/\s+/)
    .filter((id) => id.startsWith('Poll-'));

for (const id of ids) {
    const [, pollId, format] = id.match(/^Poll-(.+)-(Story|Feed|Results)$/);
    const output = `out/polls/${pollId}/${format.toLowerCase()}.png`;

    console.log(`Rendering ${output}`);
    remotion(['still', id, output, '--log=error']);
}
