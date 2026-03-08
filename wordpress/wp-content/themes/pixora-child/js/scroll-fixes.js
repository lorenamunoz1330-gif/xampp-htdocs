document.addEventListener("DOMContentLoaded", () => {
    console.log("cargo el js del tema hijo");
  if (!window.ScrollTrigger || !window.gsap) return;

  setTimeout(() => {
    ScrollTrigger.getAll().forEach(st => {
      const trigger = st.trigger;

      if (
        trigger &&
        trigger.classList &&
        trigger.classList.contains('px-portfolio-panel')
      ) {
        st.vars.start = 'top+=120 top';
        st.refresh();
      }
    });

    ScrollTrigger.refresh();
  }, 500);
});
