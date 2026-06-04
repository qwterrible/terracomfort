document.addEventListener('DOMContentLoaded', () => {
    // Существующий код для расчета высоты карточек
    const items = document.querySelectorAll('.ideas-item');
    items.forEach(item => {
        const img = item.querySelector('.ideas-img');
        img.onload = () => {
            const height = img.naturalHeight;
            const rowHeight = 10;
            const span = Math.ceil(height / rowHeight);
            item.style.gridRow = `span ${span}`;
        };
        if (img.complete) {
            img.onload();
        }
    });

    // Анимация появления карточек
    items.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        setTimeout(() => {
            item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            item.style.opacity = '1';
            item.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Анимация при наведении на карточки
    items.forEach(item => {
        item.addEventListener('mouseenter', () => {
            item.style.transition = 'transform 0.3s ease';
            item.style.transform = 'scale(1.02)';
            const title = item.querySelector('.ideas-title');
            if (title) {
                title.style.transition = 'transform 0.3s ease';
                title.style.transform = 'translateY(-5px)';
            }
        });

        item.addEventListener('mouseleave', () => {
            item.style.transform = 'scale(1)';
            const title = item.querySelector('.ideas-title');
            if (title) {
                title.style.transform = 'translateY(0)';
            }
        });
    });

    // Анимация фильтров
    const filterButtons = document.querySelectorAll('.filter-btn');
    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            btn.style.transition = 'transform 0.2s ease';
            btn.style.transform = 'scale(1.1)';
            setTimeout(() => {
                btn.style.transform = 'scale(1)';
            }, 200);
        });
    });

    // Анимация кнопки "Загрузить ещё"
    const loadMoreBtn = document.querySelector('.load-more-btn');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', () => {
            loadMoreBtn.style.transition = 'transform 0.3s ease';
            loadMoreBtn.style.transform = 'scale(0.95)';
            setTimeout(() => {
                loadMoreBtn.style.transform = 'scale(1)';
            }, 200);
        });

        loadMoreBtn.addEventListener('mouseenter', () => {
            loadMoreBtn.style.transition = 'transform 0.3s ease';
            loadMoreBtn.style.transform = 'scale(1.05)';
        });

        loadMoreBtn.addEventListener('mouseleave', () => {
            loadMoreBtn.style.transform = 'scale(1)';
        });
    }

    // Перенаправление при клике на маркер
    const markers = document.querySelectorAll('.marker');
    markers.forEach(marker => {
        marker.addEventListener('click', () => {
            const link = marker.getAttribute('data-link');
            if (link) {
                window.location.href = link; // Перенаправление на URL из data-link
            }
        });
    });
});