export default function initFaq() {
    const faqQuestions = document.querySelectorAll('.faq-question');

    faqQuestions.forEach(question => {
        question.addEventListener('click', () => {
            const faqItem = question.parentElement;
            const answer = faqItem.querySelector('.faq-answer');
            const icon = question.querySelector('.faq-icon');
            const isOpen = answer.style.maxHeight && answer.style.maxHeight !== '0px';

            // 1. Fechar todos os outros
            document.querySelectorAll('.faq-item').forEach(item => {
                item.querySelector('.faq-answer').style.maxHeight = '0px';
                item.querySelector('.faq-icon').style.transform = 'rotate(0deg)';
            });

            // 2. Abrir o atual se ele estava fechado
            if (!isOpen) {
                answer.style.maxHeight = answer.scrollHeight + "px";
                icon.style.transform = 'rotate(180deg)';
            }
        });
    });
}