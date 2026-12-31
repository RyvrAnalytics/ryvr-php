import { expect, it } from 'vitest';
import { formatChange, formatDuration } from './format';

it('carries rounded seconds into minutes and hours', () => {
    expect(formatDuration(59.9)).toBe('1m 0s');
    expect(formatDuration(3599.5)).toBe('1h 0m');
    expect(formatDuration(-42)).toBe('0s');
    expect(formatDuration(Infinity)).toBe('0s');
});

it('rounds equal gains and losses symmetrically', () => {
    expect(formatChange(1.5)).toBe('+2%');
    expect(formatChange(-1.5)).toBe('-2%');
    expect(formatChange(-0.1)).toBe('0%');
});
