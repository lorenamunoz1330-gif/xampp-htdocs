document.addEventListener("DOMContentLoaded", () => {
  const sections = document.querySelectorAll(".snap-section");
  if (!sections.length) return;

  const header = document.querySelector(".px-header-area");
  const headerOffset = header ? header.offsetHeight : 0;

  let locked = false;
  let lastScrollY = window.scrollY;
  const triggered = new Set();

  function snapTo(el) {
    locked = true;

    const finalY =
      el.getBoundingClientRect().top +
      window.scrollY -
      headerOffset -
      30;

    console.log("SNAP TITULO:", el.id || el.className);

    const currentY = window.scrollY;

    window.scrollTo({
      top: currentY + 60,
      behavior: "smooth"
    });

    setTimeout(() => {
      window.scrollTo({
        top: finalY,
        behavior: "smooth"
      });
    }, 260);

    setTimeout(() => {
      locked = false;
    }, 900);
  }

  window.addEventListener("scroll", () => {
    if (locked) return;

    const currentY = window.scrollY;
    const direction = currentY > lastScrollY ? "down" : "up";
    lastScrollY = currentY;

    if (direction !== "down") return;

    sections.forEach(section => {
      const rect = section.getBoundingClientRect();

      const triggerLine = headerOffset + 10;

      if (
        rect.top < triggerLine &&
        rect.top > -rect.height / 2 &&
        !triggered.has(section)
      ) {
        triggered.add(section);
        snapTo(section);
      }

      if (rect.top > triggerLine + 80) {
        triggered.delete(section);
      }
    });
  });
});
