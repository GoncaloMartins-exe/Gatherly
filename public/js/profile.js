function scrollEvents(direction) {
        const wrapper = document.getElementById('eventsWrapper');
        const scrollAmount = 300; 

        if (direction === 'left') {
            wrapper.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        } else {
            wrapper.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        }
    }