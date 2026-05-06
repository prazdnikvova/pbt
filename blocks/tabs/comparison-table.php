<section class="plans-comparison" aria-labelledby="plans-comparison-title">
  <div class="container">
    <div class="plans-comparison__scroll">
      <table class="plans-table">
        <caption class="visually-hidden" id="plans-comparison-title">
          <?php esc_html_e( 'Порівняння тарифів платформи', 'pbt' ); ?>
        </caption>

        <colgroup>
          <col class="plans-table__col-feature">
          <col class="plans-table__col-plan">
          <col class="plans-table__col-plan">
          <col class="plans-table__col-plan">
          <col class="plans-table__col-plan">
        </colgroup>

        <thead class="plans-table__head">
          <tr>
            <th scope="col" class="plans-table__head-cell plans-table__head-cell--feature">
              <?php esc_html_e( 'Характеристики', 'pbt' ); ?>
            </th>
            <th scope="col" class="plans-table__head-cell">Test (Free trial)</th>
            <th scope="col" class="plans-table__head-cell">Basic</th>
            <th scope="col" class="plans-table__head-cell">Pro</th>
            <th scope="col" class="plans-table__head-cell">Enterprise</th>
          </tr>
        </thead>

        <tbody>
          <!-- Основні функції -->
          <tr class="plans-table__section-row">
            <th colspan="5" scope="colgroup" class="plans-table__section-cell">
              <button
                class="plans-table__toggle"
                type="button"
                aria-expanded="true"
                aria-controls="plans-group-1"
              >
                <span class="plans-table__section-title"><?php esc_html_e( 'Основні функції', 'pbt' ); ?></span>
                <span class="plans-table__chevron" aria-hidden="true"></span>
              </button>
            </th>
          </tr>
          <tr class="plans-table__panel-row">
            <td colspan="5" class="plans-table__panel-cell">
              <div class="plans-table__panel is-open" id="plans-group-1" aria-hidden="false">
                <table class="plans-table__inner">
                  <colgroup>
                    <col class="plans-table__col-feature">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                  </colgroup>
                  <tbody>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Кількість підключених пристроїв', 'pbt' ); ?></th>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                      <td><?php esc_html_e( 'До 50', 'pbt' ); ?></td>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Кількість користувачів', 'pbt' ); ?></th>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Кількість об\'єктів', 'pbt' ); ?></th>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Кількість організацій', 'pbt' ); ?></th>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Налаштування та функції додатка', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Сповіщення про тривоги', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Стандартні звіти', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Експорт стандартних звітів (PDF / Excel)', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Дашборди для локального телебачення', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Інтеграція датчиків рівня', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Інтеграція датчиків температури', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </td>
          </tr>

          <!-- Звітність -->
          <tr class="plans-table__section-row">
            <th colspan="5" scope="colgroup" class="plans-table__section-cell">
              <button
                class="plans-table__toggle"
                type="button"
                aria-expanded="false"
                aria-controls="plans-group-2"
              >
                <span class="plans-table__section-title"><?php esc_html_e( 'Звітність', 'pbt' ); ?></span>
                <span class="plans-table__chevron" aria-hidden="true"></span>
              </button>
            </th>
          </tr>
          <tr class="plans-table__panel-row">
            <td colspan="5" class="plans-table__panel-cell">
              <div class="plans-table__panel" id="plans-group-2" aria-hidden="false" hidden>
                <table class="plans-table__inner">
                  <colgroup>
                    <col class="plans-table__col-feature">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                  </colgroup>
                  <tbody>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Пристрої та дашборди (включно з функцією спільного доступу)', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Звіти за розкладом', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Звіт про ефективність обладнання', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Звіт про активність користувачів', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Загальний огляд', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </td>
          </tr>

          <!-- Управління платформою -->
          <tr class="plans-table__section-row">
            <th colspan="5" scope="colgroup" class="plans-table__section-cell">
              <button
                class="plans-table__toggle"
                type="button"
                aria-expanded="false"
                aria-controls="plans-group-3"
              >
                <span class="plans-table__section-title"><?php esc_html_e( 'Управління платформою', 'pbt' ); ?></span>
                <span class="plans-table__chevron" aria-hidden="true"></span>
              </button>
            </th>
          </tr>
          <tr class="plans-table__panel-row">
            <td colspan="5" class="plans-table__panel-cell">
              <div class="plans-table__panel" id="plans-group-3" aria-hidden="false" hidden>
                <table class="plans-table__inner">
                  <colgroup>
                    <col class="plans-table__col-feature">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                  </colgroup>
                  <tbody>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Групи користувачів', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Ролі та права доступу', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Історія налаштувань пристроїв', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </td>
          </tr>

          <!-- Дані -->
          <tr class="plans-table__section-row">
            <th colspan="5" scope="colgroup" class="plans-table__section-cell">
              <button
                class="plans-table__toggle"
                type="button"
                aria-expanded="false"
                aria-controls="plans-group-4"
              >
                <span class="plans-table__section-title"><?php esc_html_e( 'Дані', 'pbt' ); ?></span>
                <span class="plans-table__chevron" aria-hidden="true"></span>
              </button>
            </th>
          </tr>
          <tr class="plans-table__panel-row">
            <td colspan="5" class="plans-table__panel-cell">
              <div class="plans-table__panel" id="plans-group-4" aria-hidden="false" hidden>
                <table class="plans-table__inner">
                  <colgroup>
                    <col class="plans-table__col-feature">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                  </colgroup>
                  <tbody>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Зберігання даних', 'pbt' ); ?></th>
                      <td><?php esc_html_e( '3 місяці', 'pbt' ); ?></td>
                      <td><?php esc_html_e( '1 рік', 'pbt' ); ?></td>
                      <td><?php esc_html_e( '3 роки', 'pbt' ); ?></td>
                      <td><?php esc_html_e( 'Безліміт', 'pbt' ); ?></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Експорт необроблених даних', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </td>
          </tr>

          <!-- White-labeling -->
          <tr class="plans-table__section-row">
            <th colspan="5" scope="colgroup" class="plans-table__section-cell">
              <button
                class="plans-table__toggle"
                type="button"
                aria-expanded="false"
                aria-controls="plans-group-5"
              >
                <span class="plans-table__section-title">White-labeling</span>
                <span class="plans-table__chevron" aria-hidden="true"></span>
              </button>
            </th>
          </tr>
          <tr class="plans-table__panel-row">
            <td colspan="5" class="plans-table__panel-cell">
              <div class="plans-table__panel" id="plans-group-5" aria-hidden="false" hidden>
                <table class="plans-table__inner">
                  <colgroup>
                    <col class="plans-table__col-feature">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                  </colgroup>
                  <tbody>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Для програмної платформи', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Для апаратного забезпечення', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Хостинг платформи під власним доменом', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Для друкованих плат (електроніка)', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </td>
          </tr>

          <!-- Індивідуальна розробка -->
          <tr class="plans-table__section-row">
            <th colspan="5" scope="colgroup" class="plans-table__section-cell">
              <button
                class="plans-table__toggle"
                type="button"
                aria-expanded="false"
                aria-controls="plans-group-6"
              >
                <span class="plans-table__section-title">
                  <?php esc_html_e( 'Можливості індивідуальної розробки', 'pbt' ); ?>
                  <span class="plans-table__section-note"><?php esc_html_e( '(за додатковою домовленістю)', 'pbt' ); ?></span>
                </span>
                <span class="plans-table__chevron" aria-hidden="true"></span>
              </button>
            </th>
          </tr>
          <tr class="plans-table__panel-row">
            <td colspan="5" class="plans-table__panel-cell">
              <div class="plans-table__panel" id="plans-group-6" aria-hidden="false" hidden>
                <table class="plans-table__inner">
                  <colgroup>
                    <col class="plans-table__col-feature">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                    <col class="plans-table__col-plan">
                  </colgroup>
                  <tbody>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Доступ до документації щодо API CM2W', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Індивідуальна інтеграція з ERP-системами', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Інфраструктура виділених серверів', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Інструмент штучного інтелекту (у розробці)', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Інструмент бізнес-аналітики (у розробці)', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Розробка програмного забезпечення та функцій на замовлення', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                    <tr>
                      <th scope="row" class="plans-table__feature"><?php esc_html_e( 'Розробка друкованих плат', 'pbt' ); ?></th>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot plans-table__dot--off" aria-hidden="true"></span></td>
                      <td><span class="plans-table__dot" aria-hidden="true"></span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
