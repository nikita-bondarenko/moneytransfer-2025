class Observer extends IntersectionObserver {
  onEnter = null
  onLeave = null

  constructor({ target, onEnterHandler, onLeaveHandler, threshold = '0.1' }) {

    const options = {
      root: null,
      rootMargin: "0px 0px 0px 0px",
      threshold,
    };
    const onIntersect = (entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          this.onEnter && this.onEnter()
        } else {
          this.onLeave && this.onLeave()
        }
      });
    }
    super(onIntersect, options)
    this.onEnter = onEnterHandler
    this.onLeave = onLeaveHandler
    this.observe(target)
  }
}

function debounce(func, wait, immediate) {
  var timeout;
  return function () {
    var context = this, args = arguments;
    var later = function () {
      timeout = null;
      if (!immediate) func.apply(context, args);
    };
    var callNow = immediate && !timeout;
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
    if (callNow) func.apply(context, args);
  };
}

const initFaqItemsAnimation = () => {
  const faqItems = document.querySelectorAll(".faq-item");

  Array.from(faqItems).forEach((faqItem) => {
    const faqItemOpenButton = faqItem.querySelector(".faq-item-open-button");
    const faqItemWrapper = faqItem.querySelector(".faq-item-wrapper");
    const faqItemText = faqItem.querySelector(".faq-item-text");

    faqItemOpenButton.addEventListener("click", () => {
      const isFaqItemOpened = faqItem.classList.contains("faq-item-opened");

      if (!isFaqItemOpened) {
        const faqItemTextOffsetHeight = faqItemText.offsetHeight;
        faqItemWrapper.style.height = faqItemTextOffsetHeight + "px";
        faqItem.classList.add("faq-item-opened");
      } else {
        faqItemWrapper.style.height = "0px";
        faqItem.classList.remove("faq-item-opened");
      }
    });
  });
};

const initPromitionModalPozitionSetting = () => {
  const promotionModalWindow = document.getElementById("promotion-modal");
  const setPromotionModalWindowPosition = () => {
    const viewportHeight = Math.max(
      document.documentElement.clientHeight || 0,
      window.innerHeight || 0
    );

    promotionModalWindow.style.height = viewportHeight + "px";
  };
  setPromotionModalWindowPosition();
  window.addEventListener("resize", setPromotionModalWindowPosition);
};

const initFinServicesBlocksAppearence = () => {
  const finServicesButtons = document.querySelectorAll(".fin-services-button");
  const finServicesBlocks = document.querySelectorAll(".fin-services-block");
  const finServicesWrapper = document.getElementById("fin-services-wrapper");

  // Функция для расчёта и установки высоты обёртки
  const updateWrapperHeight = () => {
    if (!finServicesWrapper) return;

    const activeBlock = document.querySelector(".fin-services-block.fin-services-active-block");
    if (activeBlock) {
      // Делаем блок временно видимым для расчёта высоты
      const originalOpacity = activeBlock.style.opacity;
      const originalPointerEvents = activeBlock.style.pointerEvents;

      activeBlock.style.opacity = '1';
      activeBlock.style.pointerEvents = 'auto';

      // Получаем высоту контента
      const blockHeight = activeBlock.scrollHeight;

      // Устанавливаем высоту обёртки
      finServicesWrapper.style.height = blockHeight + 'px';

      // Возвращаем исходные стили (они управляются CSS классами)
      activeBlock.style.opacity = originalOpacity;
      activeBlock.style.pointerEvents = originalPointerEvents;
    }
  };

  Array.from(finServicesButtons).forEach((button) => {
    const blockId = button.getAttribute("data-block-id");

    button.addEventListener("click", () => {
      // Remove active class from all buttons and blocks
      finServicesButtons.forEach((btn) =>
        btn.classList.remove("fin-services-active-button")
      );
      finServicesBlocks.forEach((block) =>
        block.classList.remove("fin-services-active-block")
      );

      // Add active class to clicked button and corresponding block
      button.classList.add("fin-services-active-button");
      const targetBlock = document.querySelector(
        `.fin-services-block[data-block-id="${blockId}"]`
      );
      if (targetBlock) {
        targetBlock.classList.add("fin-services-active-block");

        // Обновляем высоту после короткой задержки для завершения CSS transition
        setTimeout(() => {
          updateWrapperHeight();
        }, 50);
      }
    });
  });

  // Инициализируем высоту для активного блока при загрузке
  setTimeout(() => {
    updateWrapperHeight();
  }, 100);

  // Обновляем высоту при изменении размера окна
  window.addEventListener('resize', debounce(() => {
    updateWrapperHeight();
  }, 250));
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

  // Автоматическое открытие промо-модала через 4 секунды
  // Независимо от наличия кнопки, всегда открываем модал автоматически
  let isPromotionModalOpenningApproved = true

  const promotionStorageKey = 'promotion-modal-last-oppening'
  const lastOpenningDate = localStorage.getItem(promotionStorageKey)

  if (lastOpenningDate !== null) {
    const timeToLastOpenning = Date.now() - Number(lastOpenningDate)
    console.log(timeToLastOpenning)
    if (timeToLastOpenning < 1000 * 60 * 60 * 24) {
      isPromotionModalOpenningApproved = false
    }
  }

  if (isPromotionModalOpenningApproved)
    setTimeout(() => {
      const promotionModal = document.getElementById("promotion-modal");
      if (promotionModal) {
        promotionModal.classList.add("open");
        document.body.style.overflowY = "hidden";
        localStorage.setItem(promotionStorageKey, Date.now().toString())

      }
    }, 4000);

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
  // Для мобильных устройств - сразу показываем элементы
  if (window.innerWidth <= 1200) {
    const appearanceElements = document.querySelectorAll(".appear-first");
    const appearanceElementsSecond = document.querySelectorAll(".appear-second");

    setTimeout(() => {
      Array.from(appearanceElements).forEach((element) => {
        element.classList.remove("opacity-0");
        element.classList.add("opacity-100");
      });
    }, 150);

    setTimeout(() => {
      Array.from(appearanceElementsSecond).forEach((element) => {
        element.classList.remove("opacity-0");
        element.classList.add("opacity-100");
      });
    }, 1350);
  } else {
    // Для больших экранов - появление при скролле
    const appearanceElements = document.querySelectorAll(".appear-first, .appear-second");

    appearanceElements.forEach((element) => {
      new Observer({
        target: element,
        threshold: '0.1',
        onEnterHandler: () => {
          element.classList.remove("opacity-0");
          element.classList.add("opacity-100");
        }
      });
    });
  }
};

const initFinServiceCarousel = () => {
  const carousels = document.querySelectorAll(".my-carousel");

  carousels.forEach((carousel) => {
    const track = carousel.querySelector(".my-carousel-track");
    const list = carousel.querySelector(".my-carousel-list");
    const dots = carousel.querySelectorAll(".my-carousel-dots-button");
    const items = carousel.querySelectorAll(".my-carousel-list > div");

    if (!track || !list || dots.length === 0 || items.length === 0) return;

    let currentIndex = 0;
    let autoSlideInterval;
    let needsPagination = false;

    // Функция для обновления высоты обёртки карусели
    const updateCarouselWrapperHeight = () => {
      const finServicesWrapper = document.getElementById("fin-services-wrapper");
      if (finServicesWrapper) {
        const activeBlock = document.querySelector(".fin-services-block.fin-services-active-block");
        if (activeBlock && activeBlock.contains(carousel)) {
          setTimeout(() => {
            const blockHeight = activeBlock.scrollHeight;
            finServicesWrapper.style.height = blockHeight + 'px';
          }, 100);
        }
      }
    };

    // Функция для проверки необходимости пагинации
    const checkPaginationNeeded = () => {
      if (window.innerWidth > 1200) {
        // На десктопе проверяем, помещаются ли все карточки
        const containerWidth = track.offsetWidth;
        const totalItemsWidth = Array.from(items).reduce((sum, item) => sum + item.offsetWidth, 0);
        needsPagination = totalItemsWidth > containerWidth;
      } else {
        // На мобильных всегда включена пагинация
        needsPagination = true;
      }

      // Показываем/скрываем точки пагинации
      const dotsContainer = carousel.querySelector(".my-carousel-dots");
      if (dotsContainer) {
        dotsContainer.style.display = needsPagination ? 'flex' : 'none';
      }

      return needsPagination;
    };

    const updateCarousel = () => {
      checkPaginationNeeded();

      if (needsPagination) {
        const itemWidth = items[0].offsetWidth;
        const containerWidth = track.offsetWidth;
        const visibleItems = Math.floor(containerWidth / itemWidth);

        // if (window.innerWidth <= 1200) {
        // На мобильных используем горизонтальную прокрутку
        track.scrollTo({
          left: currentIndex * itemWidth,
          behavior: 'smooth'
        });
        // } else {
        // На десктопе используем transform
        // const maxIndex = Math.max(0, items.length - visibleItems);
        // currentIndex = Math.min(currentIndex, maxIndex);

        // const translateX = -currentIndex * itemWidth;
        // list.style.transform = `translateX(${translateX}px)`;
        // list.style.transition = 'transform 0.3s ease-in-out';
        // }

        // Обновляем активные точки - активны те карточки, которые видны полностью
        dots.forEach((dot, index) => {
          const isVisible = index >= currentIndex && index < currentIndex + visibleItems;
          dot.classList.toggle("active", isVisible);
        });
      } else {
        // Если пагинация не нужна, сбрасываем позицию
        track.scrollLeft = 0;
        list.style.transform = '';
        currentIndex = 0;

        // Показываем все точки как активные, так как все карточки видны
        dots.forEach((dot) => {
          dot.classList.add("active");
        });
      }

      // Обновляем высоту обёртки
      updateCarouselWrapperHeight();
    };

    // Обработчики событий для точек пагинации
    dots.forEach((dot, index) => {
      dot.addEventListener("click", (e) => {
        e.preventDefault();

        // Работает только если нужна пагинация
        if (needsPagination) {
          if (window.innerWidth > 1200) {
            // На десктопе учитываем количество видимых элементов
            const itemWidth = items[0].offsetWidth;
            const visibleItems = Math.floor(track.offsetWidth / itemWidth);
            const maxIndex = Math.max(0, items.length - visibleItems);
            currentIndex = Math.min(index, maxIndex);
          } else {
            // На мобильных - обычная логика
            currentIndex = index;

            // Останавливаем автопрокрутку при ручном переключении
            stopAutoSlide();

            // Возобновляем автопрокрутку через 5 секунд
            setTimeout(() => {
              const activeBlock = document.querySelector(".fin-services-block.fin-services-active-block");
              if (activeBlock && activeBlock.contains(carousel)) {
                startAutoSlide();
              }
            }, 5000);
          }

          updateCarousel();
        }
      });
    });

    // Автопрокрутка (только на мобильных)
    const startAutoSlide = () => {
      stopAutoSlide(); // Очищаем предыдущий интервал

      // Запускаем только на мобильных устройствах
      if (window.innerWidth <= 1200 && needsPagination) {
        autoSlideInterval = setInterval(() => {
          const activeBlock = document.querySelector(".fin-services-block.fin-services-active-block");
          if (activeBlock && activeBlock.contains(carousel)) {
            currentIndex = (currentIndex + 1) % items.length;
            updateCarousel();
          }
        }, 4000);
      }
    };

    const stopAutoSlide = () => {
      if (autoSlideInterval) {
        clearInterval(autoSlideInterval);
        autoSlideInterval = null;
      }
    };

    // Обработка touch событий (только для мобильных устройств)
    let startX = 0;
    let currentX = 0;
    let isDragging = false;

    track.addEventListener('touchstart', (e) => {
      if (window.innerWidth <= 1200 && needsPagination) {
        startX = e.touches[0].clientX;
        isDragging = true;
        stopAutoSlide();
      }
    });

    track.addEventListener('touchmove', (e) => {
      if (!isDragging || window.innerWidth > 1200) return;
      currentX = e.touches[0].clientX;
      e.preventDefault();
    });

    track.addEventListener('touchend', () => {
      if (!isDragging || window.innerWidth > 1200) return;
      isDragging = false;

      const diffX = startX - currentX;
      const threshold = 50;

      if (Math.abs(diffX) > threshold) {
        if (diffX > 0 && currentIndex < items.length - 1) {
          // Свайп влево - следующий слайд
          currentIndex++;
        } else if (diffX < 0 && currentIndex > 0) {
          // Свайп вправо - предыдущий слайд
          currentIndex--;
        }
        updateCarousel();
      }

      // Возобновляем автопрокрутку
      setTimeout(() => {
        const activeBlock = document.querySelector(".fin-services-block.fin-services-active-block");
        if (activeBlock && activeBlock.contains(carousel)) {
          startAutoSlide();
        }
      }, 3000);
    });

    // Добавляем навигационные стрелки для десктопа (если нужна пагинация)
    const addDesktopNavigation = () => {
      // Проверяем, нет ли уже стрелок
      if (carousel.querySelector('.carousel-nav-prev')) return;

      const prevButton = document.createElement('button');
      prevButton.className = 'carousel-nav-prev';
      prevButton.innerHTML = `<svg width="14" style="transform: rotate(90deg) translateY(2px);" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M12 18C10.9325 18 10.2717 17.3546 9.57681 16.6749L0.502691 7.84655C-0.167564 7.19541 -0.167564 6.13946 0.502691 5.48835C1.17178 4.83722 2.25683 4.83722 2.92588 5.48835L12 14.3156L21.0741 5.48835C21.7432 4.83722 22.8283 4.83722 23.4973 5.48835C24.1676 6.13949 24.1676 7.19544 23.4973 7.84655L14.4232 16.6749C13.7283 17.3546 13.0675 18 12 18Z" fill="currentColor"></path>
										</svg>`;
      prevButton.style.cssText = `
        position: absolute;
        top: 50%;
        left: -20px;
        transform: translateY(-50%);
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 20px;
        font-weight: bold;
        color: #333;
        z-index: 10;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: all 0.2s ease;
      `;

      const nextButton = document.createElement('button');
      nextButton.className = 'carousel-nav-next';
      nextButton.innerHTML = `<svg width="14" style="transform: rotate(-90deg) translateY(2px);" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M12 18C10.9325 18 10.2717 17.3546 9.57681 16.6749L0.502691 7.84655C-0.167564 7.19541 -0.167564 6.13946 0.502691 5.48835C1.17178 4.83722 2.25683 4.83722 2.92588 5.48835L12 14.3156L21.0741 5.48835C21.7432 4.83722 22.8283 4.83722 23.4973 5.48835C24.1676 6.13949 24.1676 7.19544 23.4973 7.84655L14.4232 16.6749C13.7283 17.3546 13.0675 18 12 18Z" fill="currentColor"></path>
										</svg>`; nextButton.style.cssText = prevButton.style.cssText.replace('left: -20px', 'right: -20px');

      // Добавляем стрелки в контейнер
      carousel.style.position = 'relative';
      carousel.appendChild(prevButton);
      carousel.appendChild(nextButton);

      // Обработчики для стрелок
      prevButton.addEventListener('click', () => {
        if (needsPagination && currentIndex > 0) {
          currentIndex--;
          updateCarousel();
        }
      });

      nextButton.addEventListener('click', () => {
        if (needsPagination) {
          const itemWidth = items[0].offsetWidth;
          const visibleItems = Math.floor(track.offsetWidth / itemWidth);
          const maxIndex = Math.max(0, items.length - visibleItems);
          if (currentIndex < maxIndex) {
            currentIndex++;
            updateCarousel();
          }
        }
      });

      // Hover эффекты
      [prevButton, nextButton].forEach(btn => {
        btn.addEventListener('mouseenter', () => {
          btn.style.background = '#f0f0f0';
          btn.style.borderColor = '#bbb';
        });

        btn.addEventListener('mouseleave', () => {
          btn.style.background = '#fff';
          btn.style.borderColor = '#ddd';
        });
      });
    };

    const removeDesktopNavigation = () => {
      const prevBtn = carousel.querySelector('.carousel-nav-prev');
      const nextBtn = carousel.querySelector('.carousel-nav-next');
      if (prevBtn) prevBtn.remove();
      if (nextBtn) nextBtn.remove();
    };

    // Наблюдатель для отслеживания видимости активного блока
    const observer = new MutationObserver((mutations) => {
      mutations.forEach((mutation) => {
        if (mutation.target.classList.contains('fin-services-active-block')) {
          if (mutation.target.contains(carousel)) {
            // Сбрасываем на первый слайд при смене блока
            currentIndex = 0;
            updateCarousel();

            // Запускаем автопрокрутку только на мобильных
            if (window.innerWidth <= 1200) {
              startAutoSlide();
            }
          } else {
            stopAutoSlide();
          }
        }
      });
    });

    // Наблюдаем за изменениями класса у всех блоков
    document.querySelectorAll('.fin-services-block').forEach(block => {
      observer.observe(block, {
        attributes: true,
        attributeFilter: ['class']
      });
    });

    // Инициализация
    updateCarousel();

    // Запускаем автопрокрутку для активного блока (только на мобильных)
    const activeBlock = document.querySelector(".fin-services-block.fin-services-active-block");
    if (activeBlock && activeBlock.contains(carousel) && window.innerWidth <= 1200) {
      startAutoSlide();
    }

    // Обработка изменения размера окна
    window.addEventListener('resize', debounce(() => {
      // При изменении размера окна пересчитываем все
      checkPaginationNeeded();

      if (window.innerWidth > 1200) {
        // На десктопе
        stopAutoSlide();
        if (needsPagination) {
          addDesktopNavigation();
        } else {
          removeDesktopNavigation();
          currentIndex = 0;
        }
      } else {
        // На мобильных
        removeDesktopNavigation();
        const activeBlock = document.querySelector(".fin-services-block.fin-services-active-block");
        if (activeBlock && activeBlock.contains(carousel) && needsPagination) {
          startAutoSlide();
        }
      }

      updateCarousel();
      updateCarouselWrapperHeight();
    }, 250));

    // Добавляем навигацию на десктопе при инициализации, если нужно
    if (window.innerWidth > 1200 && needsPagination) {
      addDesktopNavigation();
    }
  });
};

const initAppearenceAnimationOnScroll = () => {
  const appearenceElements = document.querySelectorAll(".appeare-animation");

  // Создаем observer для каждого элемента с анимацией появления
  appearenceElements.forEach((appearenceElement) => {
    if (!appearenceElement) return;

    new Observer({
      target: appearenceElement,
      onEnterHandler: () => {
        appearenceElement.classList.remove("opacity-0");
        appearenceElement.classList.add("opacity-100");

        // Обновляем высоту обёртки карусели после появления блоков (только для блоков с каруселью)
        if (appearenceElement.querySelector('.my-carousel')) {
          setTimeout(() => {
            const finServicesWrapper = document.getElementById("fin-services-wrapper");
            if (finServicesWrapper) {
              const activeBlock = document.querySelector(".fin-services-block.fin-services-active-block");
              if (activeBlock) {
                const blockHeight = activeBlock.scrollHeight;
                finServicesWrapper.style.height = blockHeight + 'px';
              }
            }
          }, 150); // Задержка для завершения анимации появления
        }
      }
    });
  });
};

const initYandexMetrikaTargets = () => {
  console.log("initYandexMetrikaTargets")

  const promotionModalGetDiscountButton = document.getElementById("promotion-modal-get-discount-button")
  promotionModalGetDiscountButton.addEventListener("click", () => {
    console.log("promotionModalGetDiscountButton clicked")
    ym(98749548, 'reachGoal', 'popup-getdiscount')
  })

  const heroConsultationButton = document.getElementById("hero-consultation-button")
  heroConsultationButton.addEventListener("click", () => {
    console.log("heroConsultationButton clicked")
    ym(98749548, 'reachGoal', 'firstview-getconsult')
  })



  // const promotionSectionButton = document.getElementById("promotion-section-button")

  // setTimeout(() => {
  //   promotionSectionButton.addEventListener("click", () => {
  //     console.log("promotionSectionButton clicked")
  //     ym(98749548,'reachGoal','learnmore-promo')
  //   })
  // }, 5000)


  const referralProgramButton = document.getElementById("referral-program-button")
  referralProgramButton.addEventListener("click", () => {
    console.log("referralProgramButton clicked")
    ym(98749548, 'reachGoal', 'tg-forpartners')
  })

  const faqModalButton = document.getElementById("faq-modal-button")
  faqModalButton.addEventListener("click", () => {
    console.log("faqModalButton clicked")
    ym(98749548, 'reachGoal', 'learnmore-paymentagent')
  })

  const makeTransferContactUsButton = document.getElementById("make-transfer-contact-us-button")
  makeTransferContactUsButton.addEventListener("click", () => {
    console.log("makeTransferContactUsButton clicked")
    ym(98749548, 'reachGoal', 'tg-transactions')
  })

  const footerContactUsButton = document.getElementById("footer-contact-us-button")
  footerContactUsButton.addEventListener("click", () => {
    console.log("footerContactUsButton clicked")
    ym(98749548, 'reachGoal', 'contactus')
  })
}

// CONSULTATION FORM HANDLING
const initConsultationForm = () => {
  const form = document.getElementById('consultation-form');
  if (!form) return;

  const submitButton = form.querySelector('button[type="submit"]');
  const originalButtonText = submitButton ? submitButton.textContent : 'Оставить заявку';
  const checkboxWrapper = form.querySelector('.consultation-section__form-checkbox-wrapper');
  const checkbox = form.querySelector('input[name="agreement"]');
  const nameInput = form.querySelector('input[name="name"]');
  const phoneInput = form.querySelector('input[name="phone"]');

  // Функция для очистки ошибок валидации
  const clearValidationErrors = () => {
    // Очищаем ошибки чекбокса
    if (checkboxWrapper) {
      checkboxWrapper.classList.remove('error', 'shake');
    }

    // Очищаем ошибки полей ввода
    const errorInputs = form.querySelectorAll('.consultation-section__form-input.error');
    const errorWrappers = form.querySelectorAll('.consultation-section__form-item-wrapper.shake');

    errorInputs.forEach(input => input.classList.remove('error'));
    errorWrappers.forEach(wrapper => wrapper.classList.remove('shake'));
  };

  // Функция для показа ошибки чекбокса
  const showCheckboxError = () => {
    if (checkboxWrapper) {
      checkboxWrapper.classList.add('error', 'shake');

      // Убираем анимацию тряски через 500ms
      setTimeout(() => {
        checkboxWrapper.classList.remove('shake');
      }, 500);
    }
  };

  // Функция для показа ошибки поля
  const showFieldError = (input) => {
    if (input) {
      input.classList.add('error');
      const wrapper = input.closest('.consultation-section__form-item-wrapper');
      if (wrapper) {
        wrapper.classList.add('shake');

        // Убираем анимацию тряски через 500ms
        setTimeout(() => {
          wrapper.classList.remove('shake');
        }, 500);
      }
    }
  };

  // Обработчик изменения чекбокса для очистки ошибки
  if (checkbox) {
    checkbox.addEventListener('change', () => {
      if (checkbox.checked) {
        checkboxWrapper.classList.remove('error', 'shake');
      }
    });
  }

  // Обработчики для очистки ошибок полей при вводе
  const setupFieldErrorClearance = (input) => {
    if (input) {
      input.addEventListener('input', () => {
        if (input.value.trim()) {
          input.classList.remove('error');
        }
      });

      input.addEventListener('focus', () => {
        input.classList.remove('error');
      });
    }
  };

  setupFieldErrorClearance(nameInput);
  setupFieldErrorClearance(phoneInput);

  const handleFormSubmit = function (e) {
    console.log("handleFormSubmit")
    e.preventDefault();
    e.stopPropagation();

    // Check if form is already being submitted
    if (submitButton && submitButton.disabled) {
      return false;
    }

    // Очищаем предыдущие ошибки
    clearValidationErrors();

    // Get form data
    const formData = new FormData(form);

    // Validate required fields
    const name = formData.get('name').trim();
    const phone = formData.get('phone').trim();
    const amount = formData.get('amount').trim();
    const message = formData.get('message').trim();
    const agreement = formData.get('agreement');

    let hasErrors = false;

    // Валидация обязательных полей (имя и телефон)
    if (!name) {
      showFieldError(nameInput);
      hasErrors = true;
    }

    if (!phone) {
      showFieldError(phoneInput);
      hasErrors = true;
    }

    // Валидация согласия с подсветкой
    if (!agreement) {
      showCheckboxError();
      hasErrors = true;
    }

    // Если есть ошибки, показываем сообщение и прерываем отправку
    if (hasErrors) {
      let errorMessage = 'Пожалуйста, заполните обязательные поля: ';
      const missingFields = [];

      if (!name) missingFields.push('<br/>Имя и Фамилия');
      if (!phone) missingFields.push('<br/>Аккаунт в TG/WA или телефон');
      if (!agreement) missingFields.push('<br/>Согласие на обработку данных');

      errorMessage += missingFields.join(', ') + '.';
      showFormMessage(errorMessage, 'error');
      return;
    }

    // Disable submit button and show loading state
    if (submitButton) {
      submitButton.disabled = true;
      submitButton.textContent = 'Отправляется...';
    }

    // Prepare data for MT Telegram Bot
    const botData = {
      name: name,
      phone: phone,
      amount: amount || '',
      message: message || '',
      source: 'moneytransfer.su',
      timestamp: new Date().toISOString()
    };

    // Send to MT Telegram Bot
    fetch('https://mt-bot.bondarenko-nikita.ru/api/form/submit', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(botData)
    })
      .then(response => response.json())
      .then(data => {
        if (data.status === 'success') {
          // showFormMessage('Ваша заявка успешно отправлена! <br/>Мы свяжемся с вами в ближайшее время.', 'success');
          // form.reset();
          // clearValidationErrors();

          // Track successful form submission
          if (typeof ym !== 'undefined') {
            ym(98749548, 'reachGoal', 'paymentagent-consult')
          }

          location.replace(`/success?v=${Date.now()}`)
        } else {
          showFormMessage(data.message || 'Произошла ошибка при отправке формы.', 'error');
        }
      })
      .catch(error => {
        console.error('Form submission error:', error);
        showFormMessage('Произошла ошибка при отправке. Попробуйте еще раз.', 'error');
      })
      .finally(() => {
        // Re-enable submit button
        if (submitButton) {
          submitButton.disabled = false;
          submitButton.textContent = originalButtonText;
        }
      });
  };

  // Add event listeners
  form.addEventListener('submit', handleFormSubmit);
  if (submitButton) {
    submitButton.addEventListener('click', handleFormSubmit);
  }
};

// Show form message function
const showFormMessage = (message, type) => {
  // Remove existing message
  const existingMessage = document.querySelector('.form-message');
  if (existingMessage) {
    existingMessage.remove();
  }

  // Create new message element
  const messageDiv = document.createElement('div');
  messageDiv.className = `form-message form-message--${type}`;
  messageDiv.innerHTML = message;

  // Style the message
  messageDiv.style.cssText = `
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  max-width: 400px;
  width: 100%;
  text-align: center;
    padding: 15px 20px;
    border-radius: 5px;
    font-size: 16px;
    font-weight: 400;
    ${type === 'success' ?
      'background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb;' :
      'background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;'
    }
  `;

  // Insert message after the form
  const form = document.getElementById('consultation-form');
  if (form && form.parentNode) {
    form.parentNode.insertBefore(messageDiv, form.nextSibling);
  }

  // Auto-remove message after 5 seconds
  setTimeout(() => {
    if (messageDiv && messageDiv.parentNode) {
      messageDiv.remove();
    }
  }, 5000);
};

document.addEventListener("DOMContentLoaded", () => {
  initFaqItemsAnimation();
  initModalOpenAnimation();
  initHeaderAnimation();
  initAppearanceAnimation();
  initFinServicesBlocksAppearence();
  initFinServiceCarousel();
  initAppearenceAnimationOnScroll();
  initPromitionModalPozitionSetting();
  initYandexMetrikaTargets();
  initConsultationForm(); // Add consultation form handling
});
