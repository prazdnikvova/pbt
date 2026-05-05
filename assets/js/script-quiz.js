/**
 * Квіз підбору рішення (блок quiz, .js-pbt-selection-quiz).
 */
document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('.js-pbt-selection-quiz').forEach(function (quiz) {
    const steps = Array.from(quiz.querySelectorAll('.js-pbt-quiz-step')).slice(0, 5);
    const progressFill = quiz.querySelector('.js-pbt-quiz-progress-fill');
    const progressText = quiz.querySelector('.js-pbt-quiz-progress-text');
    const nextButton = quiz.querySelector('.js-pbt-quiz-next');
    const footer = quiz.querySelector('.js-pbt-quiz-footer');
    const form = quiz.querySelector('.js-pbt-quiz-form');
    const selectedAnswers = new Array(5).fill('');

    let currentStep = 0;

    if (!steps.length || !nextButton || !form) return;

    function updateHiddenFields() {
      selectedAnswers.forEach(function (value, index) {
        const field = quiz.querySelector('[name="quiz_step_' + (index + 1) + '"]');

        if (field) {
          field.value = value;
        }
      });
    }

    function getSelectedStepValue(step, stepIndex, input) {
      const question = step.dataset.question || '';
      const optionId = input.dataset.optionId || input.value;
      const optionText = input.dataset.optionText || input.value;

      return 'Крок ' + (stepIndex + 1) + ': ' + question + ' | Відповідь: ' + optionText + ' | ID: ' + optionId;
    }

    function updateProgress(isCompleted) {
      const total = steps.length;
      const progress = isCompleted ? 100 : ((currentStep + 1) / total) * 100;
      const remaining = Math.max(total - currentStep, 0);

      if (progressFill) {
        progressFill.style.setProperty('--pbt-quiz-progress', progress + '%');
      }

      if (progressText) {
        progressText.textContent = isCompleted
          ? 'Опитування завершено'
          : 'Лишилось ' + remaining + ' питань';
      }
    }

    function showStep(index) {
      currentStep = index;

      steps.forEach(function (step, stepIndex) {
        step.hidden = stepIndex !== currentStep;
      });

      form.hidden = true;

      if (footer) {
        footer.hidden = false;
      }

      const checkedInput = steps[currentStep].querySelector('input[type="radio"]:checked');

      nextButton.hidden = false;
      nextButton.disabled = !checkedInput;
      nextButton.querySelector('.js-pbt-quiz-next-text').textContent =
        currentStep === steps.length - 1 ? 'До форми' : 'Далі';

      updateProgress(false);
    }

    function showForm() {
      steps.forEach(function (step) {
        step.hidden = true;
      });

      form.hidden = false;

      if (footer) {
        footer.hidden = true;
      }

      updateProgress(true);
      updateHiddenFields();
    }

    steps.forEach(function (step, stepIndex) {
      step.querySelectorAll('input[type="radio"]').forEach(function (input) {
        input.addEventListener('change', function () {
          selectedAnswers[stepIndex] = getSelectedStepValue(step, stepIndex, input);
          nextButton.disabled = false;
          updateHiddenFields();
        });
      });
    });

    nextButton.addEventListener('click', function () {
      if (currentStep < steps.length - 1) {
        showStep(currentStep + 1);
        return;
      }

      showForm();
    });

    showStep(0);
    updateHiddenFields();
  });
});
