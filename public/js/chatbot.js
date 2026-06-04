document.addEventListener('DOMContentLoaded', () => {
    const chatbotInput = document.getElementById('chatbotInput');
    const chatbotSend = document.getElementById('chatbotSend');
    const chatbotMessages = document.getElementById('chatbotMessages');
    const chatbotSuggestions = document.getElementById('chatbotSuggestions');
    const chatbotWrapper = document.getElementById('chatbotWrapper');
    const chatbotToggle = document.getElementById('chatbotToggle');
    const chatbotClose = document.querySelector('.chatbot-close');

    // Расширенный объект FAQ с иерархией вопросов
    const faq = {
        "навигация по сайту": {
            "как найти каталог товаров?": "Каталог товаров доступен в верхнем меню. Нажмите на 'Каталог', чтобы выбрать нужную категорию, например, 'Диваны' или 'Кровати'.",
            "где посмотреть идеи для интерьера?": "Идеи для интерьера находятся на странице 'Идеи'. Наведите на карточки товаров, чтобы увидеть маркеры, которые ведут к товарам в каталоге.",
            "как зарегистрироваться или войти?": "Для регистрации или входа нажмите 'Вход' в верхнем меню. Вы можете создать аккаунт или войти в существующий."
        },
        "выбор и покупка товаров": {
            "как найти диван, как на странице 'Идеи'?": "На странице 'Идеи' наведите на карточку с диваном, и вы увидите маркеры. Нажмите на маркер, чтобы перейти к товару в каталоге и добавить его в корзину.",
            "как добавить товар в корзину?": "Выберите товар в каталоге или на странице 'Идеи', нажмите на него, затем выберите 'Добавить в корзину'. После этого вы можете перейти к оформлению заказа."
        },
        "оформление заказа": {
            "как оформить заказ из корзины?": "Перейдите в 'Корзина' в верхнем меню, проверьте выбранные товары и нажмите 'Перейти к покупкам', чтобы оформить заказ.",
            "где посмотреть мои заказы?": "Ваши заказы доступны в 'Личный кабинет → Заказы' после входа в аккаунт.",
            "как изменить данные в заказе?": "Для изменения данных в заказе свяжитесь с поддержкой через 'Контакты' или проверьте возможность редактирования в 'Личный кабинет → Заказы'."
        },
        "оплата и доставка (в разработке)": {
            "какие способы оплаты доступны?": "Способы оплаты доступны на сайте, но подробности уточняйте у специалиста. Нажмите 'Связь со специалистом' для уточнения.",
            "как узнать о доставке?": "Раздел 'Доставка' находится в разработке. Для уточнения деталей свяжитесь со специалистом. Нажмите 'Связь со специалистом'."
        },
        "идеи для интерьера": {
            "как подобрать мебель для гостиной?": "Для гостиной подойдут стильные диваны, такие как 'Диван Комфорт'. Посмотрите вдохновение на странице 'Идеи' или в 'Каталог → Диваны'.",
            "где найти идеи для спальни?": "Идеи для спальни доступны на странице 'Идеи'. Например, вы можете найти кровати queen-size в 'Каталог → Кровати'.",
            "как сочетать мебель в интерьере?": "На странице 'Идеи' вы найдете примеры сочетания мебели. Например, 'Стол Обеденный' хорошо смотрится с деревянными шкафами. Перейдите в каталог, чтобы выбрать подходящие товары."
        },
        "поддержка (возврат в разработке)": {
            "как связаться с поддержкой?": "Свяжитесь с поддержкой через 'Контакты' или нажмите 'Связь со специалистом' в чат-боте.",
            "как вернуть товар?": "Раздел 'Возврат' находится в разработке. Для уточнения деталей свяжитесь со специалистом. Нажмите 'Связь со специалистом'."
        },
        "информация о сайте": {
            "где найти акции?": "Раздел 'Акции' находится в разработке. Для уточнения деталей свяжитесь со специалистом. Нажмите 'Связь со специалистом'.",
            "какие разделы есть на сайте?": "На сайте доступны 'Каталог', 'Идеи', 'Корзина', 'Заказы' и 'Регистрация'. Разделы 'Доставка', 'Возврат' и 'Акции' в разработке.",
            "как узнать больше о магазине?": "Для получения дополнительной информации свяжитесь со специалистом. Нажмите 'Связь со специалистом'."
        }
    };

    // Текущая категория и страница для отображения подсказок
    let currentCategory = null;
    let currentPage = 0;
    const categoriesPerPage = 2; // Две категории на страницу

    // Функция для отображения сообщения
    function addMessage(content, type) {
        const messageDiv = document.createElement('div');
        messageDiv.classList.add('message', type);
        messageDiv.textContent = content;
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    // Функция для отображения подсказок
    function showSuggestions(category = null, page = 0) {
        chatbotSuggestions.innerHTML = '';
        let suggestionsToShow = [];

        if (!category) {
            // Показываем основные категории с пагинацией
            suggestionsToShow = Object.keys(faq);
            const start = page * categoriesPerPage;
            const end = start + categoriesPerPage;
            suggestionsToShow = suggestionsToShow.slice(start, end);
        } else {
            // Показываем подкатегории для выбранной категории
            suggestionsToShow = Object.keys(faq[category]);
        }

        // Отображаем две кнопки с вопросами
        suggestionsToShow.slice(0, 2).forEach(item => {
            const suggestionDiv = document.createElement('div');
            suggestionDiv.classList.add('suggestion');
            suggestionDiv.textContent = item;
            suggestionDiv.addEventListener('click', () => {
                if (!category) {
                    // Если это основная категория, показываем подкатегории
                    currentCategory = item;
                    currentPage = 0; // Сбрасываем страницу при смене категории
                    showSuggestions(item);
                } else {
                    // Если это подкатегория, обрабатываем вопрос
                    handleUserInput(item);
                    currentCategory = null; // Сбрасываем категорию после выбора
                    currentPage = 0; // Сбрасываем страницу
                }
            });
            chatbotSuggestions.appendChild(suggestionDiv);
        });

        // Добавляем кнопку "Связь со специалистом"
        const contactButton = document.createElement('div');
        contactButton.classList.add('suggestion', 'special');
        contactButton.textContent = "Связь со специалистом";
        contactButton.addEventListener('click', () => {
            addMessage("Свяжитесь с нашим специалистом: Иван Иванов, тел.: +7 (999) 123-45-67, email: ivan@example.com", 'bot-message');
        });
        chatbotSuggestions.appendChild(contactButton);

        // Добавляем кнопку "Другие вопросы", если есть ещё категории
        const allCategories = Object.keys(faq);
        const totalPages = Math.ceil(allCategories.length / categoriesPerPage);
        if (page < totalPages - 1) {
            const moreButton = document.createElement('div');
            moreButton.classList.add('suggestion');
            moreButton.textContent = "Другие вопросы";
            moreButton.addEventListener('click', () => {
                currentPage++;
                showSuggestions(null, currentPage); // Показываем следующую страницу
            });
            chatbotSuggestions.appendChild(moreButton);
        }

        // Добавляем кнопку "Назад", если отображаются подкатегории
        if (category) {
            const backButton = document.createElement('div');
            backButton.classList.add('suggestion');
            backButton.textContent = "Назад";
            backButton.addEventListener('click', () => {
                currentCategory = null;
                currentPage = 0; // Сбрасываем страницу
                showSuggestions();
            });
            chatbotSuggestions.appendChild(backButton);
        }
    }

    // Функция для поиска ближайшего совпадения по ключевым словам
    function findBestMatch(inputText, questions) {
        let bestMatch = null;
        let highestScore = 0;

        // Разбиваем введенный текст на слова
        const inputWords = inputText.toLowerCase().split(/\s+/);

        // Перебираем все вопросы
        questions.forEach(question => {
            const questionWords = question.toLowerCase().split(/\s+/);
            let score = 0;

            // Считаем совпадения слов
            inputWords.forEach(word => {
                if (questionWords.includes(word)) {
                    score += 1;
                }
            });

            // Увеличиваем score, если больше совпадений
            if (score > highestScore) {
                highestScore = score;
                bestMatch = question;
            }
        });

        return bestMatch;
    }

    // Функция для обработки ввода пользователя
    function handleUserInput(inputText) {
        if (inputText.trim() === '') return;

        // Добавляем сообщение пользователя
        addMessage(inputText, 'user-message');

        // Проверяем, есть ли ответ в FAQ
        let botResponse = "Извините, я не понял ваш вопрос. Попробуйте выбрать подсказку!";
        let matchedQuestion = null;

        // Приводим введенный текст к нижнему регистру
        const inputLower = inputText.toLowerCase();

        // Если выбрана категория, ищем в текущей категории
        if (currentCategory && faq[currentCategory]) {
            // Проверяем точное совпадение
            if (faq[currentCategory][inputLower]) {
                botResponse = faq[currentCategory][inputLower];
            } else {
                // Ищем ближайшее совпадение в текущей категории
                const questionsInCategory = Object.keys(faq[currentCategory]);
                matchedQuestion = findBestMatch(inputLower, questionsInCategory);
                if (matchedQuestion) {
                    botResponse = faq[currentCategory][matchedQuestion];
                }
            }
        } else {
            // Если категория не выбрана, ищем по всем категориям
            for (const category in faq) {
                // Проверяем точное совпадение
                if (faq[category][inputLower]) {
                    botResponse = faq[category][inputLower];
                    break;
                }
            }

            // Если точного совпадения нет, ищем ближайшее совпадение
            if (botResponse === "Извините, я не понял ваш вопрос. Попробуйте выбрать подсказку!") {
                for (const category in faq) {
                    const questionsInCategory = Object.keys(faq[category]);
                    matchedQuestion = findBestMatch(inputLower, questionsInCategory);
                    if (matchedQuestion) {
                        botResponse = faq[category][matchedQuestion];
                        break;
                    }
                }
            }
        }

        // Добавляем ответ бота
        setTimeout(() => {
            addMessage(botResponse, 'bot-message');
        }, 500);

        // Очищаем поле ввода и обновляем подсказки
        chatbotInput.value = '';
        showSuggestions(currentCategory, currentPage); // Обновляем подсказки
    }

    // Обработчик отправки сообщения
    chatbotSend.addEventListener('click', () => {
        const inputText = chatbotInput.value;
        handleUserInput(inputText);
    });

    // Обработчик нажатия Enter
    chatbotInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') {
            const inputText = chatbotInput.value;
            handleUserInput(inputText);
        }
    });

    // Обработчик ввода текста для подсказок
    chatbotInput.addEventListener('input', () => {
        const inputText = chatbotInput.value.toLowerCase();
        currentPage = 0; // Сбрасываем страницу при вводе текста
        showSuggestions(); // Показываем только основные категории при вводе текста
    });

    // Открытие/закрытие чат-бота
    chatbotToggle.addEventListener('click', () => {
        console.log('Иконка нажата, переключаем класс active');
        chatbotWrapper.classList.toggle('active');
    });

    chatbotClose.addEventListener('click', () => {
        console.log('Кнопка закрытия нажата, убираем класс active');
        chatbotWrapper.classList.remove('active');
    });

    // Инициализация подсказок
    showSuggestions();
});