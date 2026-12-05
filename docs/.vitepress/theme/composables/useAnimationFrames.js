export function useAnimationFrames(isDisposed = () => false) {
  const frameIds = new Set()

  function scheduleFrame(callback) {
    const id = window.requestAnimationFrame(() => {
      frameIds.delete(id)
      if (!isDisposed()) callback()
    })
    frameIds.add(id)
    return id
  }

  function cancelFrames() {
    frameIds.forEach((id) => window.cancelAnimationFrame(id))
    frameIds.clear()
  }

  return { scheduleFrame, cancelFrames }
}
