const heroSlider = new Swiper('.hero__slider' , {
  loop: true,
});

const mobileProductsSlider = new Swiper('.mobile-products__slider' , {
  slidesPerView: 4,
  spaceBetween: 20,
});



const productsSlider = document.querySelectorAll('.products-slider__slider')

productsSlider.forEach((slider) => {
  new Swiper(slider, {
    slidesPerView: 2,
    spaceBetween: 10,

    breakpoints: {
      640: {
        slidesPerView: 3,
        spaceBetween: 20,
      },
      768: {
        slidesPerView: 4,
        spaceBetween: 20,
      },
    },
  })
})

const opinionSlider = new Swiper('.opinion__slider', {
  spaceBetween: 10,
})



const relatedSlider = new Swiper('.product-related__slider', {
  slidesPerView: 4,
    spaceBetween: 20,
})

document.addEventListener('click', function(event) {
  const button = event.target.closest('.product-quantity__button')

  if(!button) {
    return
  }

  const input = button.closest('.product-quantity').querySelector('input[type="number"]')

  if(!input) {
    return
  }

  const step = Number(input.step) || 1
  const min = Number(input.min) || 0
  const max = Number(input.max) || Infinity

  const value = (Number(input.value) || min) + Number(button.dataset.qty) * step
  input.value = Math.min(max, Math.max(min, value))
  input.dispatchEvent(new Event('change', { bubbles: true }))
}) 

const nav = document.querySelector('.header__links');
const toggleBtn = document.querySelector('.header__toggle');

toggleBtn.addEventListener('click', () => {
    nav.classList.toggle('active');
});

document.querySelector('.header__close')
  .addEventListener('click', () => nav.classList.remove('active'));


const header = document.querySelector('.header');

window.addEventListener('scroll', () => {
  let toScrollY = scrollY

  if (toScrollY > 0) {
    header.classList.add('active')
  } else {
    header.classList.remove('active')
  }

  console.log(toScrollY)
})