(() => {
    const dialog = document.getElementById('organisation-registration-dialog');
    const quizForm = document.getElementById('organisation-knowledge-quiz');
    const result = document.getElementById('organisation-quiz-result');
    const continueLink = document.getElementById('organisation-registration-continue');
    const registrationTriggers = document.querySelectorAll('[data-organisation-register]');

    if (
        !(dialog instanceof HTMLDialogElement)
        || !(quizForm instanceof HTMLFormElement)
        || !(result instanceof HTMLElement)
        || !(continueLink instanceof HTMLAnchorElement)
    ) {
        return;
    }

    let quizPassed = false;

    quizForm.addEventListener('submit', (event) => {
        event.preventDefault();

        const answers = new FormData(quizForm);
        const correctAnswers = {
            starting: 'enquiry',
            verification: 'identity',
            funding: 'no',
        };
        const score = Object.entries(correctAnswers).filter(([question, answer]) => answers.get(question) === answer).length;
        quizPassed = score === Object.keys(correctAnswers).length;

        result.dataset.result = quizPassed ? 'success' : 'error';
        result.textContent = quizPassed
            ? 'Great work! You can now register your organisation.'
            : `You got ${score} of 3 correct. Review the answers and try again.`;
        result.hidden = false;
        continueLink.hidden = !quizPassed;
    });

    registrationTriggers.forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            if (quizPassed) {
                return;
            }

            event.preventDefault();
            dialog.showModal();
        });
    });

    dialog.showModal();
})();
