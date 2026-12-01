export function throttle<Args extends unknown[]>(fn: (...args: Args) => void, waitMs: number): (...args: Args) => void {
  let lastRun = 0;
  let trailing: ReturnType<typeof setTimeout> | null = null;
  return (...args: Args): void => {
    const now = Date.now();
    const remaining = waitMs - (now - lastRun);
    if (remaining <= 0) {
      if (trailing !== null) {
        clearTimeout(trailing);
        trailing = null;
      }
      lastRun = now;
      fn(...args);
    } else if (trailing === null) {
      trailing = setTimeout(() => {
        trailing = null;
        lastRun = Date.now();
        fn(...args);
      }, remaining);
    }
  };
}
