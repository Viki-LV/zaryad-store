// завантаж цей код коли весь DOM буде завантажений
jQuery(function($) {
  const $forms = $('.variations_form'); // отримуємо всі форми з варіаціями 

  $forms.on('click', '.variations__button', function() { // коли натиснули на кнопку варіації
    const $select = $(this).closest('.variations__body').find('select'); // отримуємо селект варіації

    const value = $(this).attr('data-value'); // отримуємо значення кнопки 


    $select.val($select.val() === value ? '' : value).trigger('change'); // якщо значення селекту дорівнює значенню кнопки, то очищаємо селект, інакше встановлюємо значення кнопки і викликаємо подію change де пояснюємо woocommerce що змінилося значення варіації
  })

  $forms.on('woocommerce_update_variation_values reset_data', syncButtons); // коли змінили значення варіації або очистили селект, то синхронізуємо кнопки варіацій


  function syncButtons() {
    $forms.find('.variations__body').each(function() { // проходимо по всіх тілах варіацій
      const $select = $(this).find('select'); // отримуємо селект варіації
      const selected = $select.val() || ''; // отримуємо значення селекту

      $(this).find('.variations__button').each(function() { // проходимо по всіх кнопках варіаці
        const value = $(this).attr('data-value'); // отримуємо значення кнопки 

        const available = $select.find('option:not(:disabled)').filter(function () {
          return this.value === value;
        }).length > 0; // перевіряємо чи є значення кнопки в селекту

        $(this) 
               .toggleClass('variations__button--active', value === selected)
               .prop('disabled', !available);
      });
    });
  }

  syncButtons(); // синхронізуємо кнопки варіацій

  // $(".product__quantity .product-quantity__button").on('click', function () {
  //   const $input = $(this).closest('.product__quantity').find('input'); // отримуємо інпут кількості
  //   const direction = $(this).data('qty'); // отримуємо дата атрибут кнопки
  //   const step = Number($input.attr('step') || 1); // отримуємо значення інпута
  //   const min = Number($input.attr('min') || 1); // отримуємо мінімальне значення інпута 
  //   const max = Number($input.attr('max') || Infinity); // отримуємо максимальне значення інпута   

  //   let value = Number($input.val()) || min; 

  //   value = value + direction * step; 

  //   if (value < min) {
  //     value = min; 
  //   } 

  //   if (value > max) {
  //     value = max;  
  //   }

  //   $input.val(value).trigger('change'); // встановлюємо значення інпута і викликаємо подію change де пояснюємо woocommerce що змінилося значення кількості
  // })
})