const initFaqItemsAnimation = () => {
  const faqItems = document.querySelectorAll(".faq-item");
  Array.from(faqItems).forEach((element) => {
    const openButton = element.querySelector(".faq-item-open-button");
    const wrapper = element.querySelector(".faq-item-wrapper");
    const text = element.querySelector(".faq-item-text");

    openButton.addEventListener("click", () => {
      const height = text.clientHeight;
      if (wrapper.classList.value.includes("expanded")) {
        wrapper.style.height = `${height}px`;
        setTimeout(() => {
          wrapper.style.height = `0px`;
        });
        openButton.style.transform = "rotate(0deg)";
        wrapper.classList.remove("expanded");
      } else {
        wrapper.style.height = `${height}px`;
        openButton.style.pointerEvents = "none";
        openButton.style.transform = "rotate(-45deg)";
        wrapper.classList.add("expanded");

        setTimeout(() => {
          wrapper.style.height = `auto`;
          openButton.style.pointerEvents = "auto";
        }, 1000);
      }
    });
  });
};

const initModalOpenAnimation = () => {
  const openButtons = document.querySelectorAll(".modal-open-button");
  const modalCloseButtons = document.querySelectorAll(".modal-close-button");
  Array.from(modalCloseButtons).forEach((button) => {
    const modalId = button.getAttribute("data-modal-id");
    const modal = document.getElementById(modalId);
    button.addEventListener("click", () => {
      modal.classList.remove("open");
      document.body.style.overflowY = "auto";
    });
  });

  Array.from(openButtons).forEach((button) => {
    const modalId = button.getAttribute("data-modal-id");
    const modal = document.getElementById(modalId);
    if (modal) {
      const modalBackground = modal.querySelector(".modal-background");
      const modalWindow = modal.querySelector(".modal-window");
      button.addEventListener("click", (e) => {
        e.preventDefault();

        modal.classList.add("open");
        document.body.style.overflowY = "hidden";
      });

      const closeModal = (e) => {
        e.preventDefault();

        modal.classList.remove("open");
        document.body.style.overflowY = "auto";
      };

      modalBackground.addEventListener("click", (e) => {
        closeModal(e);
      });

      modalWindow.addEventListener("click", (e) => {
        e.stopPropagation();
      });
    }
  });
};

const initHeaderAnimation = () => {
  const navList = document.getElementById("nav-list");
  const navListMobile = document.getElementById("nav-list-mobile");

  const scrollHandler = (e) => {
    const pageYOffset = e.currentTarget.pageYOffset;
    if (pageYOffset > 30) {
      navList.classList.add("header-white");
      navListMobile.classList.add("header-white");
    } else {
      navList.classList.remove("header-white");
      navListMobile.classList.remove("header-white");
    }
  };
  window.addEventListener("scroll", scrollHandler);
};

const initAppearanceAnimation = () => {
  const firstAnimatedElements = document.querySelectorAll(".appear-first");
  const secondAnimatedElements = document.querySelectorAll(".appear-second");
  Array.from(firstAnimatedElements).forEach((element) => {
    setTimeout(() => {
      element.style.opacity = 1;
    }, 200);
  });

  Array.from(secondAnimatedElements).forEach((element) => {
    setTimeout(() => {
      element.style.opacity = 1;
    }, 1200);
  });
};

const initFinServicesBlocksAppearence = () => {
  const switchButtons = Array.from(
    document.querySelectorAll(".fin-services-button")
  );
  const blocks = Array.from(document.querySelectorAll(".fin-services-block"));
  const wrapper = document.getElementById("fin-services-wrapper");

  switchButtons.forEach((button) => {
    const blockId = button.getAttribute("data-block-id");
    button.addEventListener("click", (e) => {
      e.preventDefault();
      switchButtons.forEach((button) => {
        const dataBlockId = button.getAttribute("data-block-id");
        if (blockId === dataBlockId) {
          button.classList.add("fin-services-active-button");
        } else {
          button.classList.remove("fin-services-active-button");
        }
      });
      blocks.forEach((block) => {
        const dataBlockId = block.getAttribute("data-block-id");
        if (dataBlockId === blockId) {
          wrapper.style.height = `${block.clientHeight}px`;
          block.classList.add("fin-services-active-block");
        } else {
          block.classList.remove("fin-services-active-block");
        }
      });
    });
  });
  setTimeout(() => {
    switchButtons[0].click();
  }, 100);

  window.addEventListener("resize", () => {
    switchButtons[0].click();
  });
};

const nativeCarousel = (selector) => {
  const carousels = document.querySelectorAll(selector);
  Array.from(carousels).forEach((carousel) => {
    const track = carousel.querySelector(".my-carousel-track");
    const dots = carousel.querySelector(".my-carousel-dots");
    const list = carousel.querySelector(".my-carousel-list");

    const getPoistion = (el) => {
      return [
        el.getBoundingClientRect().left,
        el.getBoundingClientRect().right,
      ];
    };

    const setActiveDots = () => {
      const trackPosition = getPoistion(track);

      Array.from(dots.children).forEach((element, index) => {
        const cardIndex = element.getAttribute("data-card-index");
        const cardPosition = getPoistion(list.children[cardIndex]);
        if (
          cardPosition[0] - trackPosition[0] > -50 &&
          trackPosition[1] - cardPosition[1] > -50
        ) {
          element.classList.add("active");
        } else {
          element.classList.remove("active");
        }
      });
    };
    setTimeout(setActiveDots, 100);
    track.addEventListener("scroll", (e) => setActiveDots());
    Array.from(dots.children).forEach((button) =>
      button.addEventListener("click", (e) => {
        e.preventDefault();
        const cardIndex = button.getAttribute("data-card-index");

        // if (button.classList.value.includes("active")) return;
        const trackLeft = track.getBoundingClientRect().left;
        const cardLeft = list.children[cardIndex].getBoundingClientRect().left;
        const distance = cardLeft - trackLeft;
        track.scrollTo({
          left: track.scrollLeft + distance,
          behavior: "smooth",
        });
      })
    );
  });
};

const initFinServiceCarousel = () => {
  nativeCarousel(".my-carousel");
};

const initAppearenceAnimationOnScroll = () => {
  function onIntersect(entries, observer) {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = 1;
      }
    });
  }

  const options = {
    root: null, // null = viewport
    rootMargin: "0px 0px 0px 0px",
    threshold: [0.5]
  };
  const observer = new IntersectionObserver(onIntersect, options);
  const elements = document.querySelectorAll(".appeare-animation");
  Array.from(elements).forEach((element) => observer.observe(element));
};

document.addEventListener("DOMContentLoaded", () => {
  initFaqItemsAnimation();
  initModalOpenAnimation();
  initHeaderAnimation();
  initAppearanceAnimation();
  initFinServicesBlocksAppearence();
  initFinServiceCarousel();
  initAppearenceAnimationOnScroll();
});
