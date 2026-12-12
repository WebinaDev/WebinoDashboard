export function heroAutoplayDelay(count: number, paused: boolean, autoplay: boolean, reducedMotion: boolean, seconds: number): number | null {
  if (count < 2 || paused || !autoplay || reducedMotion) return null
  return Math.max(2, Math.min(30, Number.isFinite(seconds) ? seconds : 6)) * 1000
}
