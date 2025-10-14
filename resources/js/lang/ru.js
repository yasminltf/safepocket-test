export default {
    currency: {
        dollar: '$',
        euro: '€',
        pound: '£'
    },
    menu: {
        title: 'Меню',
        settings: 'Настройки',
        userAgreement: 'Пользовательское соглашение',
        privacyPolicy: 'Политика конфиденциальности',
        signOut: 'Выйти'
    },
    toast: {
        success: 'Успех',
        error: 'Ошибка',
        warning: 'Предупреждение',
        info: 'Информация',
        close: 'Закрыть',
        phoneVerificationSent: 'Код подтверждения отправлен на ваш телефон',
        phoneVerificationSuccess: 'Номер телефона успешно подтвержден',
        phoneVerificationError: 'Не удалось подтвердить номер телефона',
        phoneUpdateSuccess: 'Номер телефона успешно обновлен',
        nameUpdateSuccess: 'Имя успешно обновлено',
        dobUpdateSuccess: 'Дата рождения успешно обновлена',
        genderUpdateSuccess: 'Пол успешно обновлен',
        nationalityUpdateSuccess: 'Национальность успешно обновлена',
        residencyUpdateSuccess: 'Страна проживания успешно обновлена',
        profileImageUpdateSuccess: 'Изображение профиля успешно обновлено',
        companyInfoUpdateSuccess: 'Информация о компании успешно обновлена',
        companyLogoUpdateSuccess: 'Логотип компании успешно обновлен',
        switchedToBusinessAccount: 'Успешно переключились на бизнес-аккаунт',
        switchedToPersonalAccount: 'Успешно переключились на личный аккаунт',
        profileUpdateSuccess: 'Профиль успешно обновлен',
        genericError: 'Произошла ошибка. Пожалуйста, попробуйте еще раз.',
        sessionTerminated: 'Сессия успешно завершена',
        passwordChanged: 'Пароль успешно изменен',
        pinChanged: 'PIN-код успешно изменен',
        transactionConfirmed: 'Транзакция успешно подтверждена',
        transactionCancelled: 'Транзакция успешно отменена',
        transactionClosed: 'Транзакция успешно закрыта',
        withdrawalRequestSubmitted: 'Запрос на вывод средств успешно отправлен! Проверьте свою электронную почту для подтверждения.',
        withdrawalRequestEmailSent: 'Письмо с подтверждением отправлено на ваш зарегистрированный адрес электронной почты.',
        allowNotification: "Теперь вы будете получать от нас важные уведомления.",
    },
    withdrawal: {
        requirements: {
            title: 'Требования для вывода средств',
            description: 'Для вывода средств необходимо выполнить следующие требования:',
            currentLevel: 'Текущий уровень',
            requiredLevel: 'Требуемый уровень',
            missingRequirements: 'Недостающие требования',
            upgradeAccount: 'Улучшить аккаунт'
        }
    },
    settings: {
        darkMode: 'Темный режим',
        language: 'Язык',
        security: 'Безопасность',
        devices: 'Устройства',
        discountCodes: 'Коды скидок',
        languageDescription: 'Пожалуйста, выберите ваш язык.',
        thisDevice: 'Это устройство',
        otherDevices: 'Другие устройства',
        terminateSession: 'Завершить сессию',
        terminateSessionDescription: 'Вы уверены, что хотите завершить эту сессию?',
        terminateSessionConfirm: 'Да, завершить сессию',
        deviceDetails: 'Детали устройства',
        password: 'Пароль',
        changePassword: 'Изменить пароль',
        createPassword: 'Создать пароль',
        oldPassword: 'Старый пароль',
        newPassword: 'Новый пароль',
        confirmNewPassword: 'Подтвердите новый пароль',
        enterOldPassword: 'Введите ваш старый пароль',
        enterNewPassword: 'Введите ваш новый пароль',
        reEnterNewPassword: 'Повторно введите ваш новый пароль',
        noPasswordDescription: 'Вы вошли с помощью {provider}. Создайте пароль, чтобы защитить свой аккаунт.',
        passwordCreatedSuccess: 'Пароль успешно создан',
        passwordUpdatedSuccess: 'Пароль успешно обновлен',
        twoFactor: 'Двухфакторная аутентификация',
        enableTwoFactor: 'Включить двухфакторную аутентификацию',
        twoFactorSetupDescription: 'Добавьте дополнительный уровень безопасности к своей учетной записи, включив двухфакторную аутентификацию.',
        verificationCodeWillBeSent: 'Код подтверждения будет отправлен на ваш адрес электронной почты',
        codeSent: 'Код отправлен!',
        enterCodeSentTo: 'Введите 6-значный код, отправленный на',
        verificationCode: 'Код подтверждения',
        didntReceiveCode: 'Не получили код?',
        twoFactorEnabled: 'Двухфакторная аутентификация включена',
        twoFactorEnabledDescription: 'Ваша учетная запись теперь защищена двухфакторной аутентификацией. При каждом входе вам нужно будет вводить код, отправленный на вашу электронную почту.',
        enterCode: 'Введите код',
        enterVerificationCode: 'Введите код подтверждения',
        pinCode: 'PIN-код',
        pinCodeDescription: 'Вы должны зарегистрировать желаемый PIN-код. Мы запрашиваем ваш PIN-код для подтверждения транзакций и входа в приложение.',
        createPin: 'Создайте свой PIN-код',
        enterPin: 'Введите свой PIN-код',
        confirmPin: 'Подтвердите свой PIN-код',
        forgotPin: 'Забыли PIN-код',
        forgotPincode: 'Забыли PIN-код',
        forgotPinDescription: 'Если вы забыли свой PIN-код и хотите получить новый, пожалуйста, свяжитесь со службой поддержки.',
        twoFactorDescription: 'Для активации двухфакторной аутентификации на ваш адрес электронной почты будет отправлена ссылка',
        twoFactorDescription2: 'и вы должны нажать на ссылку, чтобы активировать двухфакторную аутентификацию.'
    },
    profile: {
        title: 'Профиль',
        personalInformationTab: 'Личная информация',
        personalinformation: 'Личная информация / Информация о компании',
        personalInformationVerified: 'Подтверждено',
        personalInformationNotVerified: 'Не подтверждено',
        personalInformationSet: 'Установлено',
        personalInformationNotSet: 'Не установлено',
        level: 'Уровень',
        verification: 'Верификация',
        address: 'Адрес',
        bank: 'Банк',
        userId: 'ID пользователя',
        completedTransactions: 'Завершенные транзакции',
        totalTransactions: 'Всего транзакций',
        pendingTransactions: 'Ожидающие транзакции',
        review: 'Отзыв',
        notVerified: 'Не подтверждено',
        notSet: 'Не установлено',
        set: 'Установлено',
        personalInformation: 'Личная информация / Информация о компании',
        starter: 'Начальный',
        company: 'Компания',
        intermediate: 'Средний',
        advanced: 'Продвинутый',
        trustedMerchant: 'Проверенный продавец',
        email: 'Электронная почта',
        switchToBusinessAccount: 'Переключиться на бизнес-аккаунт',
        switchToPersonalAccount: 'Переключиться на личный аккаунт',
        switching: 'Переключение...',
        saving: 'Сохранение...',
        saveChanges: 'Сохранить изменения',
        fullName: 'Полное имя',
        phoneNumber: 'Номер телефона',
        dateOfBirth: 'Дата рождения',
        gender: 'Пол',
        nationality: 'Национальность',
        residencyCountry: 'Страна проживания',
        profileImage: 'Изображение профиля',
        companyInformation: 'Информация о компании',
        companyName: 'Название компании',
        registrationNumber: 'Регистрационный номер',
        vatNumber: 'НДС номер',
        legalAddress: 'Юридический адрес',
        operationalAddress: 'Операционный адрес',
        countryOfIncorporation: 'Страна регистрации',
        officialEmail: 'Официальный email',
        contactPhone: 'Контактный телефон',
        companyPhone: 'Телефон компании',
        websiteUrl: 'URL веб-сайта (если есть)',
        companyLogo: 'Логотип компании',
        addressDetails: {
            recipient: "Имя получателя",
            phone: "Телефон получателя",
            title: "Название адреса"
        },
        nameModal: {
            firstName: 'Имя',
            middleName: 'Отчество',
            lastName: 'Фамилия',
            nameDescription: 'Пожалуйста, введите ваше полное имя. Эта информация будет использоваться для вашей идентификации в системе.'
        },
        profileImageModal: {
            title: 'Изображение профиля',
            companyTitle: 'Логотип компании',
            companyDescription: 'Загрузите логотип компании, чтобы персонализировать свой бизнес-аккаунт. Это изображение будет видно другим пользователям.',
            description: 'Загрузите изображение профиля, чтобы персонализировать свой аккаунт. Это изображение будет видно другим пользователям.',
            dragAndDrop: 'Перетащите ваше изображение сюда, или',
            browseFiles: 'Выберите файлы',
            maxSize: 'Максимальный размер файла: 5 МБ',
            uploadButton: 'Загрузить изображение',
            invalidImageType: 'Неверный тип файла. Пожалуйста, загрузите изображение.',
            imageTooLarge: 'Изображение слишком большое. Максимальный размер 5 МБ.',
            changeImage: 'Изменить изображение',
            addImage: 'Добавить изображение'
        },
        phoneModal: {
            title: 'Подтверждение телефона',
            phoneDescription: 'Пожалуйста, введите ваш номер телефона. Мы отправим код подтверждения на этот номер.',
            phoneNumber: 'Номер телефона',
            sendCode: 'Отправить код',
            invalidEstonianNumber: 'Пожалуйста, введите действительный эстонский мобильный номер, начинающийся с 5',
            invalidNumberDev: 'Пожалуйста, введите не менее 5 цифр',
            verificationInfo: 'В настоящее время поддерживаются только эстонские мобильные номера. Код подтверждения будет отправлен по SMS.',
            verificationInfoDev: 'Активен тестовый режим. Реальное SMS отправлено не будет, но код будет записан в логи вашего сервера.'
        },
        companyPhoneModal: {
            title: 'Подтверждение контактного телефона компании',
            phoneDescription: 'Пожалуйста, введите контактный номер телефона вашей компании. Мы отправим код подтверждения на этот номер.',
            phoneNumber: 'Контактный номер телефона',
            sendCode: 'Отправить код',
            invalidEstonianNumber: 'Пожалуйста, введите действительный эстонский мобильный номер, начинающийся с 5',
            invalidNumberDev: 'Пожалуйста, введите не менее 5 цифр',
            verificationInfo: 'В настоящее время поддерживаются только эстонские мобильные номера. Код подтверждения будет отправлен по SMS.',
            verificationInfoDev: 'Активен тестовый режим. Реальное SMS отправлено не будет, но код будет записан в логи вашего сервера.'
        },
        otpModal: {
            title: 'Подтвердить код',
            enterVerificationCode: 'Введите код подтверждения, отправленный на',
            verify: 'Подтвердить',
            resend: 'Отправить код еще раз',
            codeValidTime: 'Код подтверждения действителен в течение 10 минут'
        },
        invalidPhoneData: 'Неверные данные телефона. Пожалуйста, попробуйте еще раз.',
        sendCodeFailed: 'Не удалось отправить код подтверждения. Пожалуйста, попробуйте еще раз.',
        verificationFailed: 'Верификация не удалась. Пожалуйста, проверьте код и попробуйте еще раз.',
        networkError: 'Ошибка сети. Пожалуйста, проверьте ваше интернет-соединение и попробуйте еще раз.',
        invalidVerificationCode: 'Неверный код подтверждения. Пожалуйста, попробуйте еще раз.',
        otpLimitExceeded: 'Вы достигли максимального количества кодов подтверждения (3) на сегодня. Пожалуйста, попробуйте завтра.',
        dateOfBirthModal: {
            title: 'Дата рождения',
            day: 'День',
            month: 'Месяц',
            year: 'Год',
            save: 'Сохранить',
            ageError: 'Вам должно быть не менее 18 лет, чтобы пользоваться этой услугой',
            ageRequirement: 'Вам должно быть не менее 18 лет'
        },
        genderModal: {
            title: 'Пол',
            male: 'Мужской',
            female: 'Женский',
            other: 'Другой'
        },
        nationalityModal: {
            title: 'Национальность',
            searchPlaceholder: 'Поиск национальности...',
            noResults: 'Национальность, соответствующая вашему поиску, не найдена.',
            warning: 'Примечание: После выбора национальность нельзя изменить.'
        },
        residencyModal: {
            title: 'Страна проживания',
            description: 'Пожалуйста, выберите вашу страну проживания.'
        },
        companyModal: {
            title: 'Информация о компании',
            companyName: 'Название компании',
            companyNameDescription: 'Введите юридическое название, зарегистрированное в вашей стране',
            registrationNumber: 'Регистрационный номер',
            registrationNumberDescription: 'Код регистрации компании или номер регистрации бизнеса',
            vatNumber: 'НДС номер',
            vatNumberDescription: 'Номер налога на добавленную стоимость (если применимо)',
            legalAddress: 'Юридический адрес',
            legalAddressDescription: 'Адрес зарегистрированного офиса',
            operationalAddress: 'Операционный адрес',
            operationalAddressDescription: 'Адрес ведения бизнеса (если отличается от юридического адреса)',
            countryOfIncorporation: 'Страна регистрации',
            countryOfIncorporationDescription: 'Страна, где зарегистрирована компания',
            officialEmail: 'Официальный email',
            officialEmailDescription: 'Основной email для корпоративной связи',
            contactPhone: 'Контактный телефон',
            contactPhoneDescription: 'Основной бизнес-телефон',
            websiteUrl: 'URL веб-сайта',
            websiteUrlDescription: 'Веб-сайт компании (необязательно, но рекомендуется)',
            companyLogo: 'Логотип компании',
            companyLogoDescription: 'Загрузите логотип вашей компании (необязательно)',
            save: 'Сохранить информацию о компании',
            cancel: 'Отмена'
        },
        support: 'Поддержка',
    },
    address: {
        addNew: 'Добавить новый адрес',
        recipientName: "Полное имя получателя",
        recipientPhone: "Мобильный номер получателя",
        recipient: "Имя получателя",
        phone: "Телефон получателя",
        title: "Название адреса",
        country: 'Страна',
        state: 'Область/Штат',
        city: 'Город',
        zipCode: 'Почтовый индекс',
        streetLine: 'Улица, дом, квартира',
        waiting: 'В ожидании',
        verified: 'Подтверждено',
        office: 'Офис',
        home: 'Дом',
        detailTitle: 'Детали адреса',
        delivery: {
            title: 'Адрес доставки',
            title2: 'Название',
            description: 'Пожалуйста, добавьте ваш адрес доставки.',
            recipientName: 'Полное имя получателя',
            recipientPhone: 'Мобильный номер получателя'
        }
    },
    devices: {
        title: 'Устройства',
        thisDevice: 'Это устройство',
        otherDevices: 'Другие устройства:',
        androidVersion: 'Версия OS',
        location: 'Местоположение',
        lastActive: 'Последняя активность',
        terminateSession: 'Завершить сессию',
        terminating: 'Завершение...'
    },
    signOut: {
        title: 'Запомнить данные для входа?',
        rememberAndSignOut: 'Запомнить и выйти',
        signOut: 'Выйти',
        description: 'В следующий раз вы сможете войти без ввода имени пользователя или пароля.'
    },
    language: {
        title: 'Язык',
        selectPrompt: 'Пожалуйста, выберите ваш язык.',
        english: 'Английский',
        estonian: 'Эстонский',
        russian: 'Русский'
    },
    notifications: {
        title: 'Уведомления',
        mark_all_read: 'Отметить все как прочитанные',
        no_notifications: 'Нет уведомлений',
        no_notifications_desc: 'У вас пока нет уведомлений. Они появятся здесь, когда вы получите обновления.',
        mark_as_read: 'Отметить как прочитанное',
        mark_all_read_success: 'Все уведомления отмечены как прочитанные',
        mark_all_read_error: 'Не удалось отметить уведомления как прочитанные',
        action_success: 'Действие успешно выполнено',
        action_error: 'Не удалось выполнить действие',
        loading: 'Загрузка...',
        enablePush: 'Включить Push-уведомления',
        enablePushDescription: 'Получайте мгновенные обновления о транзакциях, платежах и сообщениях, даже когда приложение закрыто.',
        enable: 'Включить',
        later: 'Позже',
        transaction_request: 'Новый запрос на транзакцию',
        buy_request: 'Запрос на покупку',
        transaction_confirmed: 'Транзакция подтверждена',
        invoice_issued: 'Счет-фактура выставлен',
        payment_successful: 'Платеж успешен',
        payment_received: 'Платеж получен',
        item_shipped: 'Товар отправлен',
        delivery_confirmed: 'Доставка подтверждена',
        review_request: 'Оставить отзыв',
        wallet_credited: 'Кошелек пополнен',
        actions: {
            confirm: 'Подтвердить',
            cancel: 'Отменить',
            accept: 'Принять',
            decline: 'Отклонить',
            make_payment: 'Оплатить',
            ship_item: 'Отправить',
            confirm_receipt: 'Подтвердить получение',
            leave_review: 'Оставить отзыв',
            view_transaction: 'Посмотреть транзакцию',
            pay: 'Оплатить',
            refuse: 'Отклонить'
        },
        status: {
            pending: 'Ожидание',
            waiting_confirmation: 'Ожидание подтверждения',
            accepted: 'Принято',
            rejected: 'Отклонено',
            cancelled: 'Отменено',
            completed: 'Завершено',
            shipped: 'Отправлено',
            delivered: 'Доставлено',
            expired: 'Истекло',
            dispute: 'Диспут',
            refunded: 'Возвращено'
        }
    },
    level: {
        starter: 'Начальный',
        basic: 'Базовый',
        intermediate: 'Средний',
        advanced: 'Продвинутый',
        trustedMerchant: 'Проверенный продавец',
        joiningInBuyingAndSellingTransactions: 'Участие в транзакциях покупки и продажи',
        createSalesTransaction: 'Создание транзакции продажи',
        theWalletAmountCannotBeWithdrawn: 'Сумма в кошельке не может быть выведена.',
        maximumOneOpenTransaction: 'Максимум одна открытая транзакция',
        maximumTransactionAmount500Euros: 'Максимальная сумма транзакции 500 евро',
        maximumTransactionAmount1000Euros: 'Максимальная сумма транзакции 1000 евро',
        maximumTransactionAmount2000Euros: 'Максимальная сумма транзакции 2000 евро',
        maximumTransactionAmount5000Euros: 'Максимальная сумма транзакции 5000 евро',
        maximumTransactionAmount10000Euros: 'Максимальная сумма транзакции 10000 евро',
        youCan: 'Вы можете:',
        emailConfirmation: 'Подтверждение по электронной почте',
        mobileNumberVerification: 'Подтверждение номера мобильного телефона',
        verification: 'Верификация',
        basicDescription: 'Требуется подтверждение по электронной почте и телефону. Можно присоединяться к транзакциям в качестве покупателя или продавца, создавать транзакции только в качестве продавца.',
        intermediateDescription: 'Требуется подтверждение по электронной почте, телефону и удостоверению личности. Можно создавать транзакции в качестве продавца. Может потребоваться биометрическая верификация.',
        advancedDescription: 'Все требования среднего уровня плюс верификация адреса и биометрическая верификация. Полный доступ к созданию и присоединению к транзакциям.',
        trustedMerchantDescription: 'Все верификации пройдены. Требуется 98%+ успешных транзакций. Неограниченные транзакции с более высокими лимитами.',
        requirements: 'Требования',
        transactionLimits: 'Лимиты транзакций',
        maxAmount: 'Макс. сумма',
        maxTransactions: 'Макс. открытых транзакций',
        commissionRate: 'Комиссия',
        canWithdraw: 'Можно выводить средства',
        requiresBiometric: 'Требуется биометрия',
        requiresBankAccount: 'Требуется банковский счет',
        requiresAddress: 'Требуется верификация адреса',
        requiresIdVerification: 'Требуется верификация ID',
        idVerification: 'Верификация ID',
        addressVerification: 'Верификация адреса',
        biometricVerification: 'Биометрическая верификация',
        canWithdrawFunds: 'Можно выводить средства',
        unlimitedOpenTransactions: 'Неограниченное количество открытых транзакций',
        lowerCommissionRate: 'Более низкая комиссия',
        trustedMerchantRequirements: 'Требования для проверенного продавца',
        allVerificationsComplete: 'Все верификации пройдены',
        minimum98PercentSuccessRate: 'Минимум 98% успешных транзакций',
        adminApprovalRequired: 'Требуется одобрение администратора',
        addressVerificationDescription: 'Пожалуйста, предоставьте данные вашего адреса и загрузите документы, подтверждающие адрес, для верификации.',
        addressVerificationImages: 'Изображения для верификации адреса',
        addressVerificationImagesDescription: 'Загрузите четкое фото документа, подтверждающего ваш адрес (счет за коммунальные услуги, выписка из банка и т.д.)',
        clickToUploadImages: 'Нажмите, чтобы загрузить изображения',
        submitForVerification: 'Отправить на верификацию',
        submitNewVerification: 'Отправить новый адрес для верификации',
        uploadedImages: "Загруженные изображения",
        addressVerificationNote: "Ваша верификация адреса будет рассмотрена нашей командой в течение 24-48 часов.",
        maxImagesError: 'Вы можете загрузить только 1 изображение за раз',
        fillRequiredFields: 'Пожалуйста, заполните все обязательные поля',
        uploadOneImage: 'Пожалуйста, загрузите изображение вашего документа, подтверждающего адрес',
        submitFailed: 'Не удалось отправить верификацию адреса. Пожалуйста, попробуйте еще раз.',
        imageSelected: 'Изображение выбрано',
        selectedImage: 'Выбранное изображение',
        singleImageInfo: 'JPG, PNG (Макс. 5 МБ)',
        imageSlotFilled: 'Изображение выбрано - нажмите, чтобы заменить',
        imagePreviewTitle: 'Предпросмотр изображения',
        fullSizePreview: 'Предпросмотр в полном размере',
        addressDocument: 'Документ, подтверждающий адрес',
        selectAddressOption: 'Выберите вариант адреса',
        selectAddressOptionDescription: 'Вы можете использовать существующий адрес или добавить новый для верификации',
        useExistingAddress: 'Использовать существующий адрес',
        addNewAddress: 'Добавить новый адрес',
        selectExistingAddress: 'Выберите существующий адрес',
        selectedAddress: 'Выбранный адрес',
        deliveryAddress: 'Адрес доставки'
    },
    payment: {
        paymentWasSuccessful: 'Оплата прошла успешно.',
        paymentSuccessDetail: 'Ваш платеж на сумму {amount} был успешно обработан.',
        invoiceWasCreated: 'Счет успешно создан',
        invoiceSuccessDetail: 'Ваш счет на сумму {amount} был создан и отправлен на вашу электронную почту.',
        payment: 'Оплата',
        title: 'Оплата',
        paymentMethod: 'Способ оплаты',
        byWallet: 'С кошелька',
        byBank: 'Банком',
        myWalletBalance: 'Баланс моего кошелька',
        depositToWallet: 'Пополнить кошелек',
        walletPaymentNote: 'При оплате через кошелек с вашего кошелька будет списана сумма {amount}.',
        insufficientBalance: 'Недостаточно средств',
        pleaseDepositMore: 'Пожалуйста, пополните свой кошелек',
        processing: 'Обработка...',
        pay: 'Оплатить',
        onlineBanking: 'Онлайн-банкинг',
        visaMastercard: 'Visa/Mastercard',
        paymentByInvoice: 'Оплата по счету',
        paymentByInvoiceSubtitle: "(по всему ЕС)",
        onlineBankingSubtitle: "Эстония, Латвия, Литва) + Revolut",
        totalAmount: 'Общая сумма',
        bankPaymentComingSoon: 'Оплата банковским переводом скоро появится',
        useWalletForNow: 'Пожалуйста, используйте оплату с кошелька.',
        productSummary: 'Информация о продукте',
        price: 'Цена',
        total: 'Итого',
        deliveryDetails: 'Детали доставки',
        deliveryAddress: 'Адрес доставки',
        timeLeftToConfirmInvitation: 'Осталось времени для подтверждения приглашения',
        timeLeftToConfirm: 'Осталось времени для подтверждения',
        shippingPost: 'Доставка/Почта',
        shippingDelivery: 'Доставка',
        deliveryTimeToPost: 'Время доставки на почту',
        shippingCostQuestion: 'Стоимость доставки?',
        continueToPay: 'Перейти к оплате',
        paymentSuccessful: 'Оплата прошла успешно.',
        paymentSuccessMessage: 'При нажатии кнопки "Оплатить" с вашего кошелька будет списана сумма {amount}.',
        transactionDetails: 'Детали транзакции',
        amount: 'Сумма',
        date: 'Дата',
        product: 'Товар',
        share: 'Поделиться',
        download: 'Скачать',
        backToTransactions: 'Назад к транзакциям',
        bankPaymentNote: 'Оплата банковским переводом будет доступна в ближайшее время.',
        paymentFailed: 'Оплата не удалась',
        transactionCompleted: 'Транзакция успешно завершена',
        shareTransaction: 'Поделиться транзакцией',
        downloadReceipt: 'Скачать квитанцию',
        shippingPaidBy: 'Доставку оплачивает {payer}',
        timeToConfirm: 'Время на подтверждение',
        timeToPost: 'Время на отправку',
        shippingProvider: 'Служба доставки',
        continueToPayment: 'Перейти к оплате',
        paymentByWallet: 'Оплата с кошелька',
        enterYourPin: 'Введите ваш PIN-код',
        verifyingPin: 'Проверка PIN-кода...',
        pinRequired: 'Требуется PIN-код',
        pinRequiredDescription: 'Для оплаты с кошелька вам необходимо сначала активировать PIN-код. Это поможет защитить ваши транзакции.',
        activatePinCode: 'Активировать PIN-код',
        walletDeductionNote: 'При нажатии кнопки "Оплатить" сумма {amount} будет направлена на эту транзакцию.',
        amountPaid: 'Оплаченная сумма',
        paidBy: 'Оплатил',
        paymentDate: 'Дата оплаты',
        showPaymentReceipt: 'Показать квитанцию об оплате',
        waiting: 'В ожидании',
        paid: 'Оплачено',
        cancelledToPay: 'Оплата отменена',
        wallet: 'Кошелек',
        invoiceSuccess: 'Счет успешно отправлен',
        sentToEmail: 'Отправлено на электронную почту',
        receiptSuccess: 'Квитанция успешно создана',
        receiptNumber: 'Номер квитанции',
        receiptSentToEmail: 'Квитанция отправлена на вашу электронную почту',
        downloadInvoice: 'Скачать счет',
        shareReceipt: 'Поделиться квитанцией',
        receiptDetails: 'Детали квитанции',
        paymentReceipt: 'Квитанция об оплате',
        walletPaymentReceipt: 'Квитанция об оплате с кошелька',
        invoiceDetails: 'Детали счета',
        invoiceNumber: 'Номер счета',
        invoiceSentToEmail: 'Счет отправлен на электронную почту',
        paymentSummary: 'Сводка по оплате',
        receiptSummary: 'Сводка по квитанции',
        productPrice: 'Цена товара',
        shippingCost: 'Стоимость доставки',
        fee: 'Комиссия',
        discount: 'Скидка на комиссию',
        totalReceipt: 'Итоговая квитанция',
        me: 'я',
        seller: 'продавец',
        buyer: 'покупатель',
        everypaySuccess: {
            title: 'Оплата транзакции прошла успешно',
            paymentReceived: 'Платеж получен!',
            thankYou: 'Спасибо за вашу оплату. Ваш платеж за транзакцию был успешно обработан.',
            paymentDetails: 'Детали платежа',
            transactionCode: 'Код транзакции',
            product: 'Товар',
            amount: 'Сумма',
            reference: 'Референс',
            status: 'Статус',
            completed: 'Завершено',
            date: 'Дата',
            whatHappensNext: 'Что происходит дальше?',
            nextStepsDescription: 'Продавец был уведомлен и теперь отправит ваш товар. Вы можете отслеживать прогресс в деталях транзакции.',
            goToTransaction: 'Посмотреть транзакцию',
            goToTransactions: 'Мои транзакции'
        },
        everypayFailure: {
            title: 'Оплата транзакции не удалась',
            paymentFailed: 'Платеж не удался',
            tryAgain: 'Ваш платеж не удалось обработать. Пожалуйста, попробуйте еще раз.',
            paymentDetails: 'Детали платежа',
            transactionCode: 'Код транзакции',
            product: 'Товар',
            amount: 'Сумма',
            reference: 'Референс',
            status: 'Статус',
            failed: 'Не удалось',
            date: 'Дата',
            whatHappened: 'Что произошло?',
            failureDescription: 'Ваш платеж не был завершен. Это может быть связано с недостаточными средствами, проблемами с картой или отменой платежа.',
            retryPayment: 'Повторить платеж',
            goToTransaction: 'Посмотреть транзакцию',
            goToTransactions: 'Мои транзакции'
        }
    },
    shipping: {
        notification: {
            title: 'Товар отправлен',
            subject: 'Ваш товар был отправлен!',
            greeting: 'Отличные новости! Продавец отправил ваш товар и предоставил информацию для отслеживания.',
            message: 'Мы рады сообщить, что {sellerName} успешно отправил ваш товар по транзакции №{transactionId}.',
            trackingInfo: 'Информация для отслеживания',
            trackingCode: 'Код отслеживания',
            trackingWebsite: 'Сайт для отслеживания',
            additionalNotes: 'Дополнительные примечания',
            shippingReceipt: 'Квитанция об отправке',
            receiptAttached: 'Квитанция об отправке прикреплена к этому письму. Этот документ подтверждает, что ваш товар был должным образом отправлен и может быть использован для отслеживания.',
            importantReminder: 'Важное напоминание',
            reminderText: 'Когда вы получите посылку, пожалуйста:',
            reminderItems: [
                'Запишите видео во время распаковки посылки, чтобы убедиться, что все в порядке',
                'Проверьте, что товар соответствует описанию и находится в ожидаемом состоянии',
                'Подтвердите получение в вашем аккаунте SafePocket в указанный срок'
            ],
            viewTransaction: 'Посмотреть транзакцию',
            contactSeller: 'Связаться с продавцом',
            footerMessage: 'Вы можете отслеживать свою посылку, используя предоставленную выше информацию. Если у вас есть какие-либо вопросы или опасения, пожалуйста, не стесняйтесь обращаться к продавцу через чат SafePocket.'
        }
    },
    common: {
        home: 'Главная',
        done: 'Готово',
        continue: 'Продолжить',
        edit: 'Редактировать',
        close: 'Закрыть',
        save: 'Сохранить',
        cancel: 'Отмена',
        version: 'Версия',
        pending: 'В ожидании',
        verified: 'Подтверждено',
        off: 'Выкл',
        on: 'Вкл',
        or: 'Или с',
        acceptAndActivate: 'Принять и активировать',
        unableToAccessCamera: 'Не удается получить доступ к камере. Убедитесь, что разрешения для камеры предоставлены.',
        acceptAndContinue: 'Принять и продолжить',
        recording: 'Запись',
        stopRecording: 'Остановить запись',
        record: 'Записать',
        yourBrowserDoesNotSupportTheVideoTag: 'Ваш браузер не поддерживает тег video.',
        acceptAndUpload: 'Принять и загрузить',
        upload: 'Загрузить',
        addNewAddress: 'Добавить новый адрес',
        more: 'Больше',
        address: 'Адрес',
        ticket: 'Тикет',
        wallet: 'Кошелек',
        transaction: 'Транзакция',
        chat: 'Чат',
        profile: 'Профиль',
        userAgreement: 'Пользовательское соглашение',
        privacyPolicy: 'Политика конфиденциальности',
        collapse: 'Свернуть',
        cameraInUse: 'Камера в настоящее время используется другим приложением. Пожалуйста, закройте другие приложения, которые могут использовать камеру.',
        delete: 'Удалить',
        confirm: 'Подтвердить',
        back: 'Назад',
        confirmed: 'Подтверждено',
        clearAll: 'Очистить',
        all: 'Все',
        loading: 'Загрузка',
        retry: 'Повторить',
        previous: 'Предыдущая',
        pageOf: 'Страница {current} из {total}',
        ok: 'OK',
        submitting: 'Отправка...',
        processing: 'Обработка',
        completed: 'Завершено',
        backToSettings: 'Назад к настройкам',
        today: 'Сегодня',
        yesterday: 'Вчера',
        lastWeek: 'Прошлая неделя',
        lastMonth: 'Прошлый месяц',
        date: 'Дата',
        fromDate: 'С даты',
        toDate: 'По дату',
        apply: 'Применить',
        next: 'Далее',
        tryAgain:  'Попробовать снова',
        sendCode: 'Отправить код',
        sending: 'Отправка...',
        verify: 'Подтвердить',
        verifying: 'Подтверждение...'
    },
    auth: {
        login: 'Войти',
        signup: 'Зарегистрироваться',
        loginWithFacebook: 'Войти через Facebook',
        loginWithGoogle: 'Войти через Google',
        signupWithFacebook: 'Зарегистрироваться через Facebook',
        signupWithGoogle: 'Зарегистрироваться через Google',
        welcomeBack: 'Привет, с возвращением! 👋',
        enterEmail: 'Введите вашу электронную почту',
        enterPassword: 'Введите ваш пароль',
        enterFullName: 'Введите ваше полное имя',
        rememberMe: 'Запомнить меня',
        forgotPassword: 'Забыли пароль?',
        forgotPasswordDescription: 'Нет проблем. Просто сообщите нам ваш адрес электронной почты, и мы вышлем вам ссылку для сброса пароля, которая позволит вам выбрать новый.',
        sendResetLink: 'Отправить ссылку для сброса пароля',
        resetPassword: 'Сбросить пароль',
        resetPasswordDescription: 'Введите ваш новый пароль ниже, чтобы завершить процесс сброса пароля.',
        acceptTerms: 'Я принимаю Условия использования и Политику конфиденциальности',
        verificationLinkSent: 'Ссылка для подтверждения отправлена',
        verificationEmailSent: "Мы отправили ссылку для подтверждения на",
        checkEmailAndClick: 'Пожалуйста, проверьте свою электронную почту и нажмите на ссылку, чтобы завершить регистрацию.',
        didntReceiveEmail: "Не получили письмо? Попробуйте еще раз",
        emailVerified: 'Электронная почта успешно подтверждена!',
        emailVerificationTitle: 'Подтверждение электронной почты',
        emailVerificationSuccess: 'Ваша электронная почта была успешно подтверждена!',
        emailVerificationError: 'Неверная ссылка для подтверждения.',
        emailAlreadyVerified: 'Ваша электронная почта уже подтверждена.',
        goToLogin: 'Перейти к входу',
        backToHome: 'Вернуться на главную',
        accountSuspended: 'Аккаунт заблокирован',
        accountSuspendedMessage: 'Ваш аккаунт был заблокирован. Пожалуйста, обратитесь в службу поддержки за помощью.',
        backToLogin: 'Назад ко входу'
    },
    verification: {
        title: 'Верификация',
        description: 'Завершите верификацию, чтобы разблокировать все функции',
        companyNotice: {
            title: 'Верификация компании',
            description: 'Как корпоративный аккаунт, вы можете верифицироваться только с помощью национального удостоверения личности. Другие методы верификации недоступны для бизнес-аккаунтов.'
        },
        methods: {
            passport: 'Паспорт',
            nationalId: 'Национальное удостоверение личности',
            drivingLicense: 'Водительское удостоверение'
        },
        status: {
            notVerified: 'Не подтверждено',
            pending: 'В ожидании',
            verified: 'Подтверждено',
            rejected: 'Отклонено'
        },
        passport: {
            title: 'Верификация по паспорту',
            welcomeDescription: 'Сделайте четкое фото вашего паспорта. Съемка камерой мобильного устройства улучшит качество фото.',
            document: 'Паспорт',
            selfie: 'Селфи'
        },
        nationalId: {
            title: 'Верификация по национальному ID',
            welcomeDescription: 'Сделайте четкие фото обеих сторон вашего национального удостоверения личности. Съемка камерой мобильного устройства улучшит качество фото.',
            front: 'Лицевая сторона',
            back: 'Оборотная сторона',
            selfie: 'Селфи'
        },
        drivingLicense: {
            title: 'Верификация по водительскому удостоверению',
            welcomeDescription: 'Сделайте четкое фото вашего водительского удостоверения. Съемка камерой мобильного устройства улучшит качество фото.',
            front: 'Лицевая сторона',
            back: 'Оборотная сторона',
            selfie: 'Селфи'
        },
        selfie: {
            title: 'Верификация по селфи',
            welcomeDescription: 'Запишите короткое видео, на котором вы произносите фразу, указанную ниже. Это поможет нам подтвердить вашу личность.',
            context: 'Произнесите эту фразу:',
            shoutOut1: 'SafePocket - лучший!',
            shoutOut2: 'Я люблю безопасные платежи!',
            shoutOut3: 'Цифровой кошелек - это потрясающе!',
            shoutOut4: 'SafePocket рулит!',
            shoutOut5: 'Безопасные транзакции для всех!'
        },
        submitting: 'Отправка вашей верификации...',
        submissionFailed: 'Отправка верификации не удалась. Пожалуйста, попробуйте еще раз.',
        waitingConfirmation: {
            title: 'Верификация в процессе',
            description: 'Ваша верификация обрабатывается. Обычно это занимает 24-48 часов. Мы уведомим вас, как только она будет завершена.'
        },
        personalInfoRequired: 'Требуется личная информация',
        companyInfoRequired: 'Требуется информация о компании',
        emailFixRequired: "Отсутствует email!",
        emailNotAccessible: "Поле email не было получено",
        emailNotAccessibleFor: "Возможно, это связано с тем, что email отсутствует, недействителен или не подтверждён.",
        emailNotAccessibleButton: "Введите свой email здесь",
        sendCode: "Отправить код",
        sendingVerifyCode: "Отправка кода...",
        verifyCode: "Подтвердить код",
        verifyingCode: "Проверка...",
        verified: "подтверждено. перенаправление...",
        enterEmail: "вашemail",
        enterEmailCode: "******",
        enterEmailCodeLabel: "Введите код подтверждения",
        enterEmailLabel: "Введите ваш email",
        cannotAccess: 'Вы не можете получить доступ к верификации',
        personalInfoMessage: 'Для доступа к функциям верификации вы должны сначала заполнить свою личную информацию.',
        companyInfoMessage: 'Для доступа к функциям верификации вы должны сначала заполнить информацию о своей компании.',
        pleaseCompleteFirst: 'Пожалуйста, сначала заполните свою информацию.',
        completePersonalInfo: 'Заполнить личную информацию',
        completeCompanyInfo: 'Заполнить информацию о компании'
    },
    bank: {
        title: 'Банк',
        addNew: 'Добавить новый банковский счет',
        description: 'Пожалуйста, введите информацию о вашем банковском счете',
        name: 'Имя владельца счета',
        bank: 'Название банка',
        iban: 'IBAN',
        swiftCode: 'SWIFT/BIC код',
        additionalInfo: 'Дополнительная информация',
        country: 'Страна',
        logo: 'Логотип',
        companyBankAccount: 'Банковский счет компании (IBAN)',
        companyBankName: 'Название банка',
        companyCountry: 'Страна банковского счета',
        withdrawalNote: 'Мы будем выводить деньги только на счета, принадлежащие вам, а не кому-то другому.',
        loading: 'Загрузка банковских счетов...',
        noAccounts: 'Банковские счета еще не добавлены.',
        deleteConfirm: 'Вы уверены, что хотите удалить этот банковский счет?',
        addSuccess: 'Банковский счет успешно добавлен',
        addError: 'Не удалось добавить банковский счет',
        deleteSuccess: 'Банковский счет успешно удален',
        deleteError: 'Не удалось удалить банковский счет',
        loadError: 'Не удалось загрузить банковские счета'
    },
    wallet: {
        deposit: {
            title: 'Пополнить',
            amount: 'Сумма',
            amountDescription: 'Пожалуйста, введите сумму, которую вы хотите внести.',
            paymentMethod: 'Способ оплаты',
            fee: 'Комиссия',
            totalPay: 'Итого к оплате',
            next: 'Далее',
            comingSoon: 'Скоро',
            comingSoonMessage: 'Этот способ оплаты скоро будет доступен!',
            onlyInvoiceAllowed: 'В настоящее время доступна только оплата по счету.',
            invoiceSent: 'Счет был отправлен на ваш адрес электронной почты: {email}',
            invoiceSuccess: 'Счет на пополнение успешно создан!',
            invoiceFailed: 'Не удалось создать счет',
            invoiceError: 'Произошла ошибка при создании счета.',
            paymentInitiated: 'Платеж успешно инициирован!',
            paymentFailed: 'Платеж не удался',
            paymentError: 'Произошла ошибка при обработке платежа',
            onlineBanking: "Интернет-банкинг",
            onlineBankingSubtitle: "(Эстония, Латвия, Литва) + Revolut",
            card: "Visa/Mastercard",
            cardSubtitle: "Visa/Mastercard",
            invoice: "Оплата по счету",
            invoiceSubtitle: "(По всей Европе)",
            everypaySuccess: {
                title: 'Платеж успешен',
                paymentReceived: 'Платеж получен!',
                thankYou: 'Спасибо за ваш депозит. Ваш платеж был успешно обработан.',
                paymentDetails: 'Детали платежа',
                amount: 'Сумма',
                reference: 'Ссылка',
                status: 'Статус',
                completed: 'Завершено',
                date: 'Дата',
                whatHappensNext: 'Что дальше?',
                nextStepsDescription: 'Ваши средства будут немедленно добавлены к балансу вашего кошелька. Теперь вы можете использовать эти средства для транзакций.',
                goToWallet: 'Перейти в кошелек',
                goToDashboard: 'Перейти на панель управления'
            },
            everypayFailure: {
                title: 'Платеж не удался',
                paymentFailed: 'Платеж не удался',
                tryAgain: 'Ваш депозит не удалось обработать. Пожалуйста, попробуйте еще раз.',
                paymentDetails: 'Детали платежа',
                amount: 'Сумма',
                reference: 'Ссылка',
                status: 'Статус',
                failed: 'Не удалось',
                date: 'Дата',
                whatHappened: 'Что произошло?',
                failureDescription: 'Ваш платеж не был завершен. Это может быть связано с недостаточными средствами, проблемами с картой или отменой платежа.',
                retryPayment: 'Повторить платеж',
                goToWallet: 'Перейти в кошелек',
                goToDashboard: 'Перейти на панель управления'
            }
        },
        withdraw: {
            title: 'Вывести',
            preWithdrawTitle: 'Предварительный отчет о выводе средств',
            amount: 'Сумма',
            amountDescription: 'Введите сумму, которую вы хотите вывести',
            requestedAmount: 'Запрошенная сумма',
            bankName: 'Название банка',
            iban: 'IBAN',
            fullName: 'Полное имя',
            fee: 'Комиссия',
            theAmountYouReceive: 'Сумма, которую вы получите',
            withdrawButton: 'Вывести',
            enterPin: 'Введите ваш PIN-код',
            bankAccount: 'Банковский счет',
            bankAccountDescription: 'Выберите ваш банковский счет',
            addBank: 'Добавить банковский счет',
            confirmToReceive: 'Подтвердить получение',
            yourBalance: 'Ваш баланс',
            loadingBankAccounts: 'Загрузка банковских счетов...',
            noBankAccounts: 'Банковские счета не найдены. Пожалуйста, сначала добавьте один.',
            successTitle: 'Запрос на вывод средств успешен',
            successDescription: 'Вы получите средства в течение 1-3 рабочих дней.'
        },
        transactions: 'Транзакции',
        amount: 'Сумма',
        index: {
            title: 'Кошелек',
            availableBalance: 'Доступный баланс',
            allTransactions: 'Все транзакции',
            pendingTransactions: 'Ожидающие транзакции',
            completedTransactions: 'Завершенные транзакции',
            pending: 'В ожидании',
            filters: 'Фильтры',
            deposit: 'Пополнение',
            withdraw: 'Вывод',
            noTransactions: 'У вас пока нет транзакций',
            noPendingTransactions: 'У вас пока нет ожидающих транзакций',
            noCompletedTransactions: 'У вас пока нет завершенных транзакций',
            transactionRef: 'ID транзакции',
            product: 'Товар',
            category: 'Категория',
            bank: 'Банк',
            paymentMethod: 'Способ оплаты',
            expiresAt: 'Истекает'
        }
    },
    navigation: {
        home: 'Главная',
        wallet: 'Кошелек',
        transactions: 'Транзакции',
        chat: 'Чат',
        profile: 'Профиль'
    },
    chat: {
        title: 'Чат',
        searchPlaceholder: 'Поиск по чатам...',
        noChats: 'Нет доступных чатов',
        noChatsDescription: 'Начните транзакцию, чтобы начать общаться с другими пользователями',
        noFilteredResults: 'Не найдено чатов, соответствующих вашим фильтрам',
        noFilteredResultsDescription: 'Попробуйте изменить ваши фильтры или поисковые запросы.',
        clearFiltersAndShowAll: 'Очистить фильтры и показать все',
        regularChats: 'Обычные чаты',
        activeFilters: 'Активные фильтры',
        you: 'Вы',
        notification: {
            newMessage: 'Новое сообщение от {sender}',
            messagePreview: '{message} - {product}'
        },
        messagePlaceholder: 'Введите ваше сообщение...',
        buyer: 'Покупатель',
        seller: 'Продавец',
        errors: {
            sendFailed: 'Не удалось отправить сообщение. Пожалуйста, попробуйте еще раз.'
        },
        role: {
            title: 'Моя роль'
        },
        status: {
            completed: 'Завершено',
            canceled: 'Отменено',
            pending: 'В ожидании',
            successful: 'Успешно',
            delivered: 'Доставлено',
            expired: 'Истек срок',
            pending_join: 'Ожидание присоединения',
            waiting_confirmation: 'Ожидание подтверждения',
            waiting_payment: 'Ожидание оплаты',
            payment_confirmed: 'Оплата подтверждена',
            waiting_shipping: 'Ожидание отправки',
            shipped: 'Отправлено',
            refunded: 'Возвращено',
            dispute: 'Спор'
        },
        filter: 'Фильтр',
        messages: {
            paymentRequest: 'Привет, {name}! Пожалуйста, оплатите сумму...',
            transactionConfirmed: 'Я подтвердил транзакцию...'
        },
        product: {
            title: 'Товар',
            price: 'Цена'
        },
        steps: {
            confirmation: 'Подтверждение',
            buyerPayment: 'Оплата покупателем',
            sellerSend: 'Отправка продавцом',
            buyerReceive: 'Получение покупателем',
            completed: 'Завершено',
            confirmed: 'Подтверждено',
            waitingConfirmation: 'Ожидание подтверждения',
            waitingForYourPayment: 'Ожидание вашей оплаты',
            buyerAndSellerMustConfirmTransactionBy: 'Покупатель и продавец должны подтвердить транзакцию до',
            buyerMustPayBy: 'Покупатель должен оплатить транзакцию до',
            buyerMustPay: 'Покупатель должен оплатить',
            by: '',
            pay: 'Оплатить',
            sellerMustSendBy: 'Продавец должен отправить товар до',
            markAsSent: 'Отметить как отправленное',
            confirmDeliveryReceived: 'Пожалуйста, подтвердите, что вы благополучно получили товар.',
            buyerDeliveryInstructions: 'Подтверждая получение товара, вы признаете, что транзакция была успешно завершена. Затем платеж будет перечислен на счет SafePocket продавца.',
            sellerDeliveryInstructions: 'Пожалуйста, подождите, пока покупатель подтвердит получение посылки. Как только он подтвердит доставку, транзакция будет завершена, и ваш платеж будет перечислен.',
            lastChanceToPost: 'Последний шанс отправить:',
            recipientAddress: 'Адрес получателя',
            iSent: 'Я отправил',
            noDeliveryAddress: 'Адрес доставки отсутствует',
            shippingCompany: 'Служба доставки',
            shippingCost: 'Стоимость доставки',
            shippingPaidBy: 'Доставку оплачивает',
            shippingPhone: 'Телефон для доставки',
            shippingWebsite: 'Сайт службы доставки'
        },
        popups: {
            confirmation: {
                title: 'Вы принимаете транзакцию?',
                message: 'У вас есть время до {time}, чтобы подтвердить транзакцию. В противном случае транзакция будет автоматически отменена по истечении указанного времени.',
                confirm: 'Принять',
                refuse: 'Отказаться'
            },
            address: {
                title: 'Выберите адрес доставки',
                message: 'Пожалуйста, выберите адрес, по которому вы хотите получить товар.',
                confirm: 'Подтвердить',
                refuse: 'Отмена',
                addNew: 'Добавить новый адрес'
            },
            payment: {
                title: 'Подтверждение оплаты',
                message: 'У вас есть время до {time}, чтобы оплатить ${price}. В противном случае транзакция будет автоматически отменена по истечении указанного времени.',
                pay: 'Оплатить сейчас',
                refuse: 'Отмена'
            },
            buyerPayment: {
                title: 'Оплата покупателем',
                message: 'Вы должны оплатить покупную цену в размере ${price} до {time}.',
                pay: 'Оплатить ${price}',
                refuse: 'Отказаться'
            },
            shipping: {
                title: 'Отправка продавцом',
                message: 'Пора отправить посылку покупателю, {sellerName}. У вас есть {time}, чтобы отправить посылку.'
            },
            waitForShipping: {
                title: 'Ожидание отправки',
                message: 'Продавцу, {sellerName}, было отправлено уведомление об отправке товара. Пожалуйста, дождитесь деталей доставки.'
            },
            shippingReceipt: {
                title: 'Квитанция об отправке',
                trackingCode: 'Код отслеживания',
                viewReceipt: 'Посмотреть квитанцию',
                description: 'Товар был доставлен на почту, как показано на изображении ниже.'
            },
            deliveryConfirmation: {
                title: 'Подтверждение доставки',
                message: 'Это подтверждение доставки означает, что вы подтверждаете, что получили товар благополучно и правильно. Если возникнет какая-либо проблема, вы можете снять видео распаковки товара и отправить его нам. После вашего подтверждения ваш платеж будет зачислен на счет продавца.',
                confirm: 'Да, я получил',
                reportProblem: 'Сообщить о проблеме',
                uploadFile: 'Загрузить файл'
            },
            closeTransaction: {
                title: 'Закрыть транзакцию',
                message: 'Вы уверены, что хотите закрыть эту транзакцию? Это действие нельзя отменить, и оно приведет к отмене транзакции.',
                confirm: 'Да, закрыть транзакцию',
                cancel: 'Отмена'
            }
        },
        tooltips: {
            report: 'Сообщить о проблеме',
            chatWith: 'Чат с ',
            edit: 'Редактировать транзакцию',
            replicate: 'Дублировать транзакцию',
            history: 'История транзакции',
            close: 'Закрыть транзакцию',
            chatDisabled: 'Чат отключен для этого статуса транзакции'
        },
        fileUpload: {
            title: 'Загрузить файлы',
            dropFiles: 'Перетащите файлы сюда или нажмите, чтобы выбрать',
            supportedFormats: 'Поддерживаемые форматы: JPG, PNG, PDF',
            selectFiles: 'Выбрать файлы',
            selectedFiles: 'Выбранные файлы',
            send: 'Отправить',
            remove: 'Удалить',
            preview: 'Предпросмотр',
            filesSentSuccessfully: '{count} файл(ов) успешно отправлено',
            uploading: 'Загрузка',
            pleaseWait: 'Пожалуйста, подождите, пока ваши файлы загружаются...'
        },
        cancel: {
            confirmation: 'Вы уверены, что хотите отменить эту транзакцию? Это действие нельзя отменить.',
            success: 'Транзакция успешно отменена',
            error: 'Не удалось отменить транзакцию'
        }
    },
    support: {
        title: 'Поддержка',
        create_ticket: 'Создать новый тикет',
        submit_ticket: 'Отправить тикет',
        new_ticket_prompt: 'Чтобы создать новый тикет поддержки, пожалуйста, введите ваше сообщение ниже и нажмите "Отправить".',
        waiting_for_supporter_title: 'Ожидание ответа специалиста поддержки',
        waiting_for_supporter_message: 'Мы получили ваше сообщение. Наша служба поддержки ответит вам в ближайшее возможное время. Пожалуйста, подождите немного.',
        create_new_ticket: 'Создать новый тикет',
        security: 'Безопасность',
        ticket_created_successfully: 'Тикет поддержки успешно создан!',
        ticket_creation_failed: 'Не удалось создать тикет поддержки. Пожалуйста, попробуйте еще раз.',
        form: {
            title: 'Заголовок',
            category: 'Категория',
            priority: 'Приоритет',
            message: 'Сообщение',
        },
        validation: {
            title_required: 'Заголовок обязателен',
            title_min_length: 'Заголовок должен содержать не менее 3 символов',
            title_max_length: 'Заголовок не может превышать 255 символов',
            category_required: 'Категория обязательна',
            priority_required: 'Приоритет обязателен',
            content_required: 'Сообщение обязательно',
            fix_errors: 'Пожалуйста, исправьте ошибки валидации перед отправкой'
        },
        status: {
            pending: 'В ожидании',
            completed: 'Завершено',
            closed: 'Закрыто',
        }
    },
    dashboard: {
        title: 'Главная',
        transactions: {
            title: 'Транзакции',
            noTransactions: 'У вас еще нет транзакций',
            seeDetails: 'Посмотреть детали',
            successful: 'Успешно',
            pending: 'В ожидании',
            canceled: 'Отменено',
            createNew: 'Создать новую транзакцию'
        },
        wallet: {
            title: 'Мой кошелек',
            balance: 'Баланс',
            transactionDetails: 'Детали транзакции',
            transactionDate: 'Дата',
            transactionAmount: 'Сумма',
            transactionPhone: 'Телефон',
            transactionProduct: 'Товар',
            receiptNumber: 'Номер квитанции',
            invoiceNumber: 'Номер счета',
            downloadReceipt: 'Скачать квитанцию',
            downloadInvoice: 'Скачать счет',
            status: {
                pending: 'В ожидании',
                completed: 'Завершено',
                failed: 'Неудачно',
                cancelled: 'Отменено'
            }
        },
        history: {
            title: 'История транзакций',
            seeDetails: 'Посмотреть детали',
            requestTo: 'Запрос к',
            transactionId: 'Код ссылки',
            product: 'Товар',
            category: 'Категория',
            stepDetails: 'Детали шага будут здесь...',
            buy: 'Купить',
            sell: 'Продать',
            status: {
                successful: 'Успешно',
                pending: 'В ожидании',
                canceled: 'Отменено'
            },
            steps: {
                confirmation: 'Подтверждение',
                buyerPayment: 'Оплата покупателем',
                sellerSend: 'Отправка продавцом',
                buyerReceived: 'Получено покупателем'
            }
        }
    },
    transaction: {
        title: 'Транзакции',
        newTransaction: 'Новая транзакция',
        requestTo: 'Запрос к',
        details: 'Детали транзакции',
        id: 'ID транзакции',
        recent_transactions: 'Люди, с которыми у вас недавно были транзакции.',
        searchResults: 'Результаты поиска',
        noRecentTransactions: 'Недавних транзакций не найдено',
        noSearchResults: 'Пользователи, соответствующие вашему поиску, не найдены',
        addBuyerModal: {
            title: 'Добавить покупателя',
            subtitle: 'Пожалуйста, укажите пользователя, которого вы хотите добавить.'
        },
        deliveryAddressPopup: {
            newAddress: 'Новый адрес',
            savedAddress: 'Сохраненный адрес',
            delivery_address_title: 'Адрес доставки',
            please_select_buyers_address: 'Пожалуйста, выберите адрес покупателя.',
            new_address: 'Новый адрес',
            saved_address: 'Сохраненный адрес',
            title_placeholder: 'Название',
            title_label: 'Название',
            recipient_full_name_placeholder: 'Полное имя получателя',
            recipient_full_name_label: 'Полное имя получателя',
            recipient_mobile_number_placeholder: 'Мобильный номер получателя',
            recipient_mobile_number_label: 'Мобильный номер получателя',
            country_placeholder: 'Страна',
            country_label: 'Страна',
            state_placeholder: 'Область/Штат',
            state_label: 'Область/Штат',
            city_placeholder: 'Город',
            city_label: 'Город',
            zip_code_placeholder: 'Почтовый индекс',
            zip_code_label: 'Почтовый индекс',
            street_line_placeholder: 'Улица, дом, квартира',
            street_line_label: 'Улица, дом, квартира',
            creating: 'Создание...',
            create_and_select: 'Создать и выбрать',
            no_saved_addresses_found: 'Сохраненных адресов не найдено',
            no_buyer_addresses_found: 'Адресов покупателя не найдено',
            done: 'Готово'
        },
        shippingPopup: {
            title: "Доставка/Почта",
            subtitle: "Пожалуйста, укажите службу доставки.",
            shippingCost: "Стоимость доставки?",
            buyer: "Покупатель",
            seller: "Продавец",
            shippingCostOnMe: "Стоимость доставки за мой счет.",
            shippingCostOnBuyer: "Стоимость доставки за счет покупателя.",
            shippingCostOnSeller: "Стоимость доставки за счет продавца.",
            shippingDeliveryTime: "Время доставки на почту продавцом",
            shippingDelivery: "Доставка",
            tryAgain: "Попробовать снова",
            done: "Готово",
            errorLoadingProviders: "Не удалось загрузить службы доставки",
            selectProvider: "Пожалуйста, выберите службу доставки.",
            maxHoursError: "You cannot enter more than 24 hours. Please use days for longer periods.",
            validationError: "Validation Error"
        },
        timeToConfirmPopup: {
            title: "Time To Confirm",
            subtitle: "Please Select The Time Left To Confirm.",
            selectTime: "Select Time",
            done: "Done",
            maxHoursError: "You cannot enter more than 24 hours. Please use days for longer periods.",
            validationError: "Validation Error"
        },
        timeToJoinPopup: {
            title: "Time To Join",
            subtitle: "Please Select The Time Left For Others To Join This Transaction.",
            selectTime: "Select Time",
            done: "Done",
            maxHoursError: "You cannot enter more than 24 hours. Please use days for longer periods.",
            validationError: "Validation Error"
        },
        paymentDeadlinePopup: {
            title: "Payment Deadline",
            subtitle: "Please Select The Time Buyer Has To Pay.",
            selectTime: "Select Time",
            done: "Done",
            maxHoursError: "You cannot enter more than 24 hours. Please use days for longer periods.",
            validationError: "Validation Error"
        },
        timeUnits: {
            hours: "Hours",
            days: "Days"
        },
        status: {
            title: 'Последний статус транзакции',
            latestTransactionStatus: 'Последний статус транзакции',
            waitingPayment: 'Оплата покупателем',
            paymentConfirmed: 'Оплата подтверждена',
            waitingShipping: 'Отправка продавцом',
            successful: 'Успешно',
            canceled: 'Отменено',
            pendingJoin: 'Подтверждение',
            pending_join: 'Подтверждение',
            shipped: 'Отправлено',
            delivered: 'Доставлено',
            expired: 'Истек срок',
            dispute: 'Спор',
            refunded: 'Возвращено',
            waiting_confirmation: 'Ожидание подтверждения',
            waitingConfirmation: 'Ожидание подтверждения',
            waiting_payment: 'Оплата покупателем',
            payment_confirmed: 'Оплата подтверждена',
            waiting_shipping: 'Отправка продавцом'
        },
        productInfo: 'Информация о товаре',
        productName: 'Название товара',
        category: 'Категория',
        productLink: 'Ссылка на товар',
        description: 'Описание',
        parties: 'Стороны',
        role: {
            title: 'Тип транзакции',
            buyer: 'Покупатель',
            seller: 'Продавец'
        },
        waitingForYou: 'Ожидает вас',
        joinToComplete: 'Присоединитесь, чтобы завершить транзакцию',
        deliveryInfo: 'Информация о доставке',
        deliveryAddress: 'Адрес доставки',
        shippingProvider: 'Служба доставки',
        shippingPayer: 'Плательщик за доставку',
        buyerPays: 'Покупатель оплачивает доставку',
        sellerPays: 'Продавец оплачивает доставку',
        timeToPost: 'Время на отправку',
        timeToConfirm: 'Время на подтверждение',
        paymentInfo: 'Информация об оплате',
        productPrice: 'Цена товара',
        shippingCost: 'Стоимость доставки',
        platformFee: 'Комиссия платформы',
        total: 'Итого',
        createdAt: 'Создано',
        joinTransaction: 'Присоединиться к транзакции',
        joinConfirmation: 'Подтверждение присоединения к транзакции',
        search: 'Поиск транзакций...',
        filter: 'Фильтровать транзакции',
        activeFilters: 'Активные фильтры',
        noFilteredResults: 'Транзакций, соответствующих вашим фильтрам, не найдено',
        clearFiltersAndShowAll: 'Очистить фильтры и показать все',
        showingResults: 'Показано {from}-{to} из {total} результатов',
        tabs: {
            product: 'Товар',
            parties: 'Стороны',
            delivery: 'Доставка'
        },
        joinConfirmationText: 'Присоединяясь к этой транзакции, вы соглашаетесь с условиями. После присоединения вы сможете общаться с другой стороной и продолжить транзакцию.',
        confirm: 'Подтвердить',
        cancel: 'Отмена',
        create: {
            title: 'Создать новую транзакцию',
            product: {
                title: 'Название',
                titleDescription: 'Пожалуйста, укажите название товара.',
                category: 'Категория',
                categoryDescription: 'Пожалуйста, укажите категорию товара.',
                condition: 'Cостояние',
                new: 'Новый',
                used: 'Б/у',
                link: 'Ссылка на товар',
                linkDescription: 'Пожалуйста, укажите ссылку на товар.',
                price: 'Цена',
                priceDescription: 'Пожалуйста, укажите цену товара.'
            },
            parties: {
                myRole: 'Моя роль',
                buyer: 'Покупатель',
                seller: 'Продавец',
                addBuyer: 'Добавить покупателя',
                addSeller: 'Добавить продавца',
                selectParty: 'Пожалуйста, выберите {role} для транзакции',
                publicAccess: 'Публичная транзакция',
                forPublicJoining: 'Для публичного присоединения'
            },
            delivery: {
                deliveryAddress: 'Адрес доставки',
                deliveryAddressDescription: 'Пожалуйста, укажите адрес доставки.',
                shipping: 'Доставка/Почта',
                shippingDescription: 'Пожалуйста, укажите службу доставки.',
                timeToConfirm: 'Время на подтверждение приглашения',
                timeToConfirmDescription: 'Пожалуйста, укажите время на подтверждение.',
                timeToJoin: 'Время для присоединения',
                timeToJoinDescription: 'Пожалуйста, укажите оставшееся время для присоединения других.',
                paymentDeadline: 'Срок оплаты',
                paymentDeadlineDescription: 'Пожалуйста, укажите, сколько времени есть у покупателя на оплату.',
                shippingDeadline: 'Срок отправки',
                shippingDeadlineDescription: 'Пожалуйста, укажите, сколько времени есть у продавца на отправку.',
                deliveryDeadline: 'Срок доставки',
                deliveryDeadlineDescription: 'Пожалуйста, укажите ожидаемое время доставки.',
                description: 'Дополнительные детали и файлы',
                descriptionDescription: 'Пожалуйста, добавьте дополнительные детали и файлы.',
                descriptionAdded: 'Дополнительные детали добавлены',
                uploadFiles: 'Загрузить файлы (Изображения, PDF, Документы)',
                uploadedFiles: 'Загруженные файлы',
                noFilesUploaded: 'Файлы еще не загружены. Нажмите выше, чтобы добавить файлы.',
                fileSize: 'Размер файла',
                removeFile: 'Удалить файл'
            },
            next: 'Далее',
            previous: 'Назад',
            create: 'Создать',
            validationError: 'Пожалуйста, заполните все обязательные поля для продолжения',
            validationErrorTitle: 'Ошибка валидации',
            validationErrorWithStep: 'Пожалуйста, заполните все обязательные поля в разделе {step} для продолжения',
            urlValidationError: 'Пожалуйста, введите корректный URL',
            success: {
                title: 'Транзакция успешно создана',
                description: 'Ваша транзакция была успешно создана. У {buyerName} есть {timeToConfirm}, чтобы подтвердить приглашение.',
                viewTransaction: 'Посмотреть транзакцию',
                backToHome: 'Вернуться на главную'
            }
        },
        replicate: {
            title: 'Дублировать транзакцию',
            description: 'Создать новую транзакцию на основе деталей этой транзакции. Вы можете изменить любые детали перед созданием.'
        },
        transactionSuccess: {
            title: 'Транзакция создана',
            successMessage: 'Транзакция успешно создана.',
            waitingForConfirmation: 'Ожидание подтверждения транзакции от {buyerName}',
            transactionNumber: 'Ваш ID транзакции:',
            copyLink: 'Копировать ссылку',
            share: 'Поделиться',
            timeLeft: 'Осталось {time} {unit}',
            minutes: 'Минут',
            hours: 'Часов',
            days: 'Дней',
            minute: 'Минута',
            hour: 'Час',
            day: 'День',
            email: {
                transactionDescription: 'Описание транзакции',
                attachedFiles: 'Прикрепленные файлы',
                fileSize: 'КБ'
            },
            error: 'Произошла ошибка при создании транзакции'
        },
        edit: {
            title: 'Редактировать транзакцию',
            changeBuyer: 'Изменить покупателя',
            changeSeller: 'Изменить продавца',
            save: 'Сохранить изменения',
            saving: 'Сохранение...',
            error: 'Ошибка сохранения транзакции',
            notEditable: 'Эту транзакцию нельзя редактировать, так как она вышла за начальные стадии.',
            success: {
                title: 'Транзакция сохранена',
                message: 'Ваша транзакция была успешно отредактирована. Отредактированная транзакция должна быть одобрена продавцом.',
                transactionDetail: 'Детали транзакции',
                chat: 'Чат'
            }
        },
        type: 'Тип',
        buy: 'Покупка',
        sell: 'Продажа',
        createdDate: 'Дата создания',
        price: 'Цена',
        new: 'Новый',
        used: 'Б/у',
        buyer: 'Покупатель',
        seller: 'Продавец',
        me: 'Я',
        recipientFullName: "Полное имя получателя",
        recipientMobileNumber: "Мобильный номер получателя",
        country: 'Страна',
        state: 'Область/Штат',
        city: 'Город',
        zipPostalCode: 'Почтовый индекс',
        streetLine: 'Улица, дом, квартира',
        timeLeftToConfirmInvitation: 'Время на подтверждение приглашения',
        shippingPost: 'Доставка/Почта',
        shippingDelivery: 'Доставка',
        deliveryTimeToPost: 'Время доставки на почту продавцом',
        shippingCostQuestion: 'Стоимость доставки?',
        tooltips: {
            report: 'Сообщить о проблеме',
            chatWith: 'Чат с',
            edit: 'Редактировать транзакцию',
            close: 'Закрыть транзакцию',
            history: 'История транзакции'
        },
        deadlines: {
            title: 'Сроки транзакции',
            confirmation: 'Срок подтверждения',
            payment: 'Срок оплаты',
            shipping: 'Срок отправки',
            delivery: 'Срок доставки',
            expired: 'Истек',
            remaining: 'Осталось',
            overdue: 'Просрочено',
            tomorrowAt: 'Завтра в {time}',
            at: 'в'
        },
        history: {
            title: 'История транзакции',
            description: 'Просмотрите все действия и события, которые произошли в этой транзакции.',
            noHistory: 'История транзакции отсутствует.',
            loadError: 'Не удалось загрузить историю транзакции.',
            by: 'Действие от',
            system: 'Система',
            statusChange: 'Изменение статуса',
            actions: {
                created: 'Транзакция создана',
                buyerConfirmed: 'Покупатель подтвердил',
                sellerConfirmed: 'Продавец подтвердил',
                paymentCompleted: 'Оплата завершена',
                shippingStarted: 'Отправка начата',
                shippingCompleted: 'Отправка завершена',
                deliveryConfirmed: 'Доставка подтверждена',
                disputeOpened: 'Спор открыт',
                disputeResolved: 'Спор разрешен',
                cancelled: 'Транзакция отменена',
                expired: 'Срок транзакции истек',
                refunded: 'Возврат средств выполнен',
                statusChanged: 'Статус изменен',
                edited: 'Транзакция отредактирована',
                closed: 'Транзакция закрыта',
                reported: 'О транзакции сообщено',
                refused: 'От транзакции отказались'
            }
        },
        close: {
            confirmation: 'Вы уверены, что хотите закрыть эту транзакцию? Это действие нельзя отменить.',
            success: 'Транзакция успешно закрыта',
            error: 'Не удалось закрыть транзакцию'
        },
        files: {
            title: 'Файлы транзакции',
            subtitle: 'Файлы, прикрепленные к этой транзакции',
            attachedFiles: 'Прикрепленные файлы',
            noFilesAttached: 'К этой транзакции не прикреплено файлов',
            viewFiles: 'Посмотреть файлы',
            download: 'Скачать',
            preview: 'Предпросмотр',
            close: 'Закрыть'
        },
        waitingForParty: 'Ожидание стороны',
        waitingForBuyer: 'Ожидание покупателя',
        waitingForSeller: 'Ожидание продавца',
        publicTransaction: 'Публичная транзакция',
        joinAsBuyer: 'Присоединиться как покупатель',
        joinAsSeller: 'Присоединиться как продавец',
        limitReached: "Лимит транзакций достигнут",
        limitReachedMessage: "Вы достигли максимального количества открытых транзакций.",
        currentOpenTransactions: "Открытые транзакции",
        pleaseCompleteFirst: "Пожалуйста, сначала завершите существующие транзакции.",
        viewMyTransactions: "Посмотреть мои транзакции",
        completeProfile: "Завершить профиль",
        profileRequirementsMessage: "Для создания транзакции необходимо сначала завершить профиль и требования верификации."
    },
    update: {
        title: 'Доступно обновление',
        message: 'Доступна новая версия. Обновитесь сейчас, чтобы получить последние функции.',
        later: 'Позже',
        update_now: 'Обновить сейчас'
    },
    landing: {
        navigation: {
            logo: "SafePocket",
            home: "Главная",
            transactionRoadmap: "Карта транзакции",
            features: "Функции",
            faq: "ЧаВо",
            contactUs: "Связаться с нами",
            signUp: "Регистрация",
            signIn: "Вход"
        },
        hero: {
            im: 'Я',
            title1: "Никогда не покупайте и не продавайте онлайн ",
            title2: "без использования SafePocket",
            sellerOption: "Продавец",
            buyerOption: "Покупатель",
            goodsPlaceholder: "Название товара",
            pricePlaceholder: "За €",
            createTransaction: "Создать транзакцию"
        },
        transactionPath: {
            title: "Прозрачный и безопасный путь для сделок купли-продажи",
            description: "Escrow.Com — это самый безопасный способ оплаты в мире с точки зрения риска контрагента, защищающий как покупателя, так и продавца. Все средства, переводимые с использованием Escrow, хранятся на доверительном счете.",
            getStarted: "Начать сейчас"
        },
        paymentMethods: {
            title: "Разнообразные и безопасные способы оплаты",
            description: "Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец.",
            visaTitle: "Visa/Mastercard",
            visaDescription: "Продавец должен отправить заказ после оплаты.",
            invoiceTitle: "Оплата по счету",
            invoiceDescription: "Продавец должен отправить заказ после оплаты.",
            paymentSummary: "Сводка платежа",
            productPrice: "Цена товара",
            platformFee: "Комиссия платформы",
            shippingCost: "Стоимость доставки",
            totalAmount: "Общая сумма",
            bankingTitle: "Онлайн-банкинг",
            bankingDescription: "Продавец должен отправить заказ после оплаты."
        },
        features: {
            chat: "чат",
            chatDescription: "Продавец должен отправить заказ после оплаты. Продавец должен отправить заказ после оплаты. Продавец должен отправить заказ после оплаты.",
            wallet: "кошелек",
            availableFunds: "Доступные средства",
            walletWithdraw: "Вывести",
            walletDeposit: "Пополнить",
            walletDescription: "Продавец должен отправить заказ после оплаты. Продавец должен отправить заказ после оплаты. Продавец должен отправить заказ после оплаты.",
            featuresTitle: "функции",
            featuresDescription: "Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец."
        },
        faq: {
            lowFeesTitle: "Низкие комиссии за транзакции",
            lowFeesDescription: "Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец.",
            title: "Часто задаваемые вопросы",
            subtitle: "Вопросы, которые могут возникнуть у большинства пользователей"
        },
        contact: {
            phone: "+98216624754",
            email: "info{\'@\'}safepocket.com",
            formEmailPlaceholder: "Адрес электронной почты*",
            formMessagePlaceholder: "Текстовое сообщение*",
            sendButton: "ОТПРАВИТЬ",
            contactTitle: "Связаться с нами",
            contactDescription: "Вы можете использовать следующие способы, чтобы связаться с нами. Делитесь своими комментариями и предложениями с нами"
        },
        footer: {
            safe: "SAFE",
            pocket: "POCKET",
            tagline: "ПРОВЕДИТЕ БЕЗОПАСНУЮ СДЕЛКУ",
            newsletter: "РАССЫЛКА",
            newsletterSubtext: "БЕЗ СПАМА. БЕЗ МУСОРА. БЕЗ ШУТОК.",
            newsletterPlaceholder: "Адрес электронной почты*",
            subscribe: "ПОДПИСАТЬСЯ",
            support: "ПОДДЕРЖКА",
            terms: "УСЛОВИЯ И ПОЛОЖЕНИЯ",
            about: "О НАС",
            poweredBy: "© DigiXpress OÜ. Все права защищены. SafePocket — продукт, разработанный и принадлежащий DigiXpress OÜ."
        },
        chatSamples: {
            user1Message: "Привет, Араш! Пожалуйста, подтверди транзакцию.",
            user2Message: "Привет, Давид! Хорошо, сейчас подтвержу."
        }
    },
    shipping: {
        trackingCode: 'Код отслеживания',
        website: 'Веб-сайт',
        description: 'Описание',
        details: 'Детали доставки',
        shippedAt: 'Отправлено',
        receipt: 'Квитанция',
        pleaseUploadPostalReceipt: 'Пожалуйста, загрузите почтовую квитанцию.',
        uploadFile: 'Загрузить файл',
        postalReceipt: 'Почтовая квитанция',
        submitting: 'Отправка',
        done: 'Готово',
        fileTooLarge: 'Размер файла слишком большой. Максимально допустимый размер 5 МБ.',
        shippingDetailsSubmitted: 'Детали доставки успешно отправлены!',
        errorSubmittingShipping: 'Ошибка при отправке деталей доставки. Пожалуйста, попробуйте снова.',
        packageSize: 'Размер посылки',
        selectPackageSize: 'Выберите размер посылки',
        dimensions: 'Размеры',
        price: 'Цена',
        active: 'Активный',
        sortOrder: 'Порядок сортировки',
        addPackageSize: 'Добавить размер посылки',
        editPackageSize: 'Редактировать размер посылки',
        deletePackageSize: 'Удалить размер посылки',
        packageSizeName: 'Название размера',
        packageSizeDimensions: 'Размеры',
        packageSizePrice: 'Цена (€)',
        packageSizeActive: 'Активный',
        packageSizeSortOrder: 'Порядок сортировки',
        noPackageSizes: 'Нет доступных размеров посылок',
        selectPackageSizeFirst: 'Пожалуйста, сначала выберите размер посылки',
        packageSizeRequired: 'Размер посылки обязателен',
        basePrice: 'Базовая цена',
        basePriceDescription: 'Базовая цена, когда не выбран размер посылки'
    },
    shippingStep: {
        status: {
            waiting: 'В ожидании',
            sent: 'Отправлено',
            cancelled: 'Отправка отменена'
        },
        showReceipt: 'Показать квитанцию об отправке',
        receiptTitle: 'Квитанция об отправке',
        packageShipped: 'Посылка отправлена',
        transactionIdLabel: 'ID транзакции',
        trackingCodeLabel: 'Код отслеживания',
        websiteLabel: 'Сайт для отслеживания',
        shippedByLabel: 'Отправлено',
        shippingDateLabel: 'Дата отправки',
        productLabel: 'Товар',
        descriptionLabel: 'Описание',
        receiptLabel: 'Квитанция об отправке',
        addressTitle: 'Адрес получателя',
        deliveryAddress: 'Адрес доставки'
    },
    privacy: {
        title: 'Политика конфиденциальности',
        subtitle: 'Узнайте, как мы собираем, используем и защищаем вашу личную информацию',
        introduction: {
            title: 'Введение',
            content: 'Настоящая Политика конфиденциальности объясняет, как собираются и обрабатываются персональные данные на платформе SafePocket, которая принадлежит и управляется компанией DigiXpress OÜ (регистрационный номер 17068120), расположенной в Таллинне, Эстония. Компания обязуется защищать вашу конфиденциальность и обрабатывать персональные данные в соответствии с Общим регламентом по защите данных (GDPR) Европейского Союза и применимыми эстонскими законами.'
        },
        dataController: {
            title: 'Контроллер данных',
            content: 'DigiXpress OÜ, как контроллер данных, несет ответственность за сбор, использование и защиту персональных данных, предоставляемых пользователями платформы SafePocket.'
        },
        dataCollected: {
            title: 'Типы собираемых данных',
            item1: 'Личная идентификационная информация (имя, электронная почта, адрес, номер телефона)',
            item2: 'Финансовая информация (банковский счет, история транзакций)',
            item3: 'Документы KYC (удостоверение личности государственного образца, счета за коммунальные услуги, селфи)',
            item4: 'Технические данные (IP-адрес, тип браузера, информация об устройстве)'
        },
        purpose: {
            title: 'Цель сбора данных',
            item1: 'Для верификации личности пользователя (KYC)',
            item2: 'Для облегчения и обеспечения безопасности транзакций между пользователями',
            item3: 'Для предотвращения мошенничества, отмывания денег и несанкционированного доступа',
            item4: 'Для улучшения нашей платформы и обслуживания клиентов',
            item5: 'Для соблюдения юридических обязательств'
        },
        legalBasis: {
            title: 'Правовая основа для обработки',
            item1: 'Согласие пользователя',
            item2: 'Исполнение договора',
            item3: 'Юридические обязательства',
            item4: 'Законные интересы'
        },
        dataSharing: {
            title: 'Передача данных',
            content: 'SafePocket не передает ваши персональные данные третьим лицам, за исключением:',
            item1: 'Правоохранительным органам или судам по юридическому запросу или приказу',
            item2: 'Надежным партнерам (например, поставщикам платежных услуг) в рамках строгих соглашений об обработке данных'
        },
        dataRetention: {
            title: 'Хранение данных',
            content: 'Мы храним ваши данные столько времени, сколько необходимо для выполнения вышеупомянутых целей или как того требует законодательство (например, правила бухгалтерского учета). Некоторые данные могут храниться до 5 лет после закрытия аккаунта в зависимости от юридических требований.'
        },
        yourRights: {
            title: 'Ваши права',
            intro: 'Вы имеете право:',
            item1: 'Получать доступ к своим персональным данным',
            item2: 'Исправлять неточные или неполные данные',
            item3: 'Запрашивать удаление ваших данных',
            item4: 'Отозвать согласие в любое время',
            item5: 'Подать жалобу в Инспекцию по защите данных Эстонии (info{\'@\'}aki.ee)'
        },
        security: {
            title: 'Меры безопасности',
            content: 'Мы принимаем соответствующие технические и организационные меры для обеспечения безопасности ваших данных, включая шифрование, защищенные серверы и контроль доступа.'
        },
        internationalTransfers: {
            title: 'Международные передачи данных',
            content: 'В случаях, когда данные передаются за пределы Европейской экономической зоны (ЕЭЗ), мы обеспечиваем адекватную защиту с помощью Стандартных договорных положений или других правовых механизмов.'
        },
        contact: {
            title: 'Контакты',
            intro: 'Если у вас есть какие-либо вопросы по поводу настоящей Политики конфиденциальности или того, как обрабатываются ваши персональные данные, пожалуйста, свяжитесь с нами по адресу:'
        }
    },
    accountDeletion: {
        title: 'Инструкции по удалению аккаунта',
        subtitle: 'Узнайте, как запросить удаление вашего аккаунта SafePocket и связанных с ним данных',
        whatHappens: {
            title: 'Что происходит при удалении вашего аккаунта',
            point1: 'Вся ваша личная информация будет навсегда удалена из наших систем',
            point2: 'Ваша история транзакций и баланс кошелька будут навсегда удалены',
            point3: 'Все ваши верификационные документы и загруженные файлы будут удалены',
            point4: 'Вы потеряете доступ ко всем услугам и функциям SafePocket'
        },
        requirements: {
            title: 'Требования перед удалением аккаунта',
            point1: 'У вас не должно быть активных или ожидающих транзакций',
            point2: 'Баланс вашего кошелька должен быть нулевым (сначала выведите все средства)',
            point3: 'Вы должны предоставить действительное удостоверение личности для целей верификации'
        },
        howToRequest: {
            title: 'Как запросить удаление аккаунта',
            description: 'Чтобы запросить удаление вашего аккаунта и связанных с ним данных, вы можете связаться с нашей службой поддержки следующими способами:',
            contactText: 'Чтобы запросить удаление вашего аккаунта и связанных с ним данных, пожалуйста, свяжитесь с support{\'@\'}safepocket.eu или',
            clickHere: 'нажмите здесь',
            submitRequest: 'чтобы подать запрос.'
        },
        processingTime: {
            title: 'Время обработки',
            description: 'Запросы на удаление аккаунта обычно обрабатываются в течение 30 дней с момента получения вашего запроса. Вы получите подтверждающее письмо по электронной почте, как только ваш аккаунт будет успешно удален.'
        },
        contactInfo: {
            title: 'Контактная информация',
            description: 'Если у вас есть какие-либо вопросы по поводу удаления аккаунта или вам нужна помощь, пожалуйста, свяжитесь с нами:',
            contactSupport: 'Связаться с поддержкой'
        }
    },
    agreement: {
        title: 'Соглашение об условиях использования',
        subtitle: 'Пожалуйста, внимательно прочтите эти условия перед использованием услуг SafePocket',
        about: {
            title: 'О КОМПАНИИ',
            p1: '1.1 SafePocket.eu — это цифровая платформа, разработанная и управляемая компанией DigiXpress OÜ (регистрационный номер: 17068120), зарегистрированной в соответствии с законодательством Эстонии с юридическим адресом: Tedre tn 27-35, 11311 Tallinn, Estonia.',
            p2: '1.2 Платформа выступает в качестве безопасного посредника между покупателями и продавцами, временно удерживая средства на условном депонировании (эскроу) до успешного завершения транзакции.'
        },
        account: {
            title: 'РЕГИСТРАЦИЯ И БЕЗОПАСНОСТЬ АККАУНТА',
            p1: '2.1 Для использования SafePocket пользователи должны зарегистрироваться и войти в систему, используя действительный адрес электронной почты, и пройти верификацию KYC (Знай своего клиента).',
            p2: '2.2 Пользователи несут ответственность за сохранность своих учетных данных. Любая деятельность, осуществляемая через их аккаунт, считается их ответственностью.',
            p3: '2.3 Пользователи могут запросить удаление аккаунта, связавшись с support{\'@\'}safepocket.eu, при условии отсутствия активных транзакций и нулевого баланса кошелька.'
        },
        transaction: {
            title: 'ПРОЦЕСС ТРАНЗАКЦИИ',
            p1: '3.1 Транзакции могут проводиться только в евро (EUR).',
            p2: '3.2 Средства переводятся только после того, как покупатель подтвердит получение товара и выразит свое удовлетворение.',
            p3: '3.3 Если покупатель не отвечает в установленные сроки или отказывается подтвердить транзакцию без уважительной причины, SafePocket.eu имеет право рассмотреть все предоставленные доказательства и принять справедливое решение. В случаях, когда покупатель остается без ответа, система может подтвердить транзакцию в пользу продавца и перевести средства на кошелек продавца.',
            p4: '3.4 Все комиссии за вывод средств, будь то при отмене или подтверждении транзакции, автоматически рассчитываются и применяются системой по самой низкой доступной ставке либо к покупателю, либо к продавцу.'
        },
        fees: {
            title: 'КОМИССИИ',
            p1: '4.1 SafePocket.eu может взимать комиссию за обслуживание транзакций. Эти комиссии раскрываются в процессе транзакции и варьируются в зависимости от размера транзакции и уровня пользователя.'
        },
        safety: {
            title: 'БЕЗОПАСНОСТЬ И ПРЕДОТВРАЩЕНИЕ МОШЕННИЧЕСТВА',
            p1: '5.1 Все коммуникации и платежи, связанные с транзакциями, должны происходить в рамках платформы SafePocket.',
            p2: '5.2 Пользователям рекомендуется хранить все сообщения, связанные с транзакциями, в приложении, чтобы помочь в разрешении споров при необходимости.',
            p3: '5.3 Платформа использует автоматический мониторинг на основе рисков и оставляет за собой право приостанавливать транзакции для дальнейшей проверки.'
        },
        dispute: {
            title: 'РАЗРЕШЕНИЕ СПОРОВ',
            p1: '6.1 В случае спора и покупатель, и продавец должны предоставить документацию.',
            p2: '6.2 SafePocket будет действовать как нейтральный посредник и примет решение на основе представленных доказательств.'
        },
        liability: {
            title: 'ОТВЕТСТВЕННОСТЬ',
            p1: '7.1 SafePocket не является стороной договора купли-продажи между пользователями. Он только облегчает удержание и перечисление средств.',
            p2: '7.2 SafePocket не гарантирует качество или законность товаров, обмененных через платформу.'
        },
        responsibilities: {
            title: 'ОБЯЗАННОСТИ ПОЛЬЗОВАТЕЛЯ',
            p1: '8.1 Пользователи должны действовать добросовестно и соблюдать все применимые законы ЕС и Эстонии.',
            p2: '8.2 Запрещенные действия включают, но не ограничиваются мошенничеством, домогательствами, размещением незаконного контента, отмыванием денег и использованием поддельных документов.',
            p3: '8.3 Запрещенные товары включают оружие, контрафактные товары, материалы для взрослых, контролируемые вещества и все, что нарушает правила ЕС.'
        },
        termination: {
            title: 'ПРЕКРАЩЕНИЕ И ПРИОСТАНОВКА АККАУНТА',
            p1: '9.1 SafePocket может приостановить или прекратить действие аккаунтов, нарушающих условия, в том числе за мошенническое или оскорбительное поведение.'
        },
        data: {
            title: 'ОБРАБОТКА ДАННЫХ И КОНФИДЕНЦИАЛЬНОСТЬ',
            p1: '10.1 DigiXpress OÜ, как контроллер данных, обрабатывает персональные данные в соответствии с Общим регламентом по защите данных ЕС (GDPR).',
            p2: '10.2 Собираемые данные включают, но не ограничиваются, данными для верификации личности, историей транзакций и сообщениями в рамках платформы.',
            p3: '10.3 Данные могут быть переданы правоохранительным органам или судам по юридическому запросу. Надежные партнеры могут привлекаться для содействия в предоставлении услуг, все в рамках соглашений, соответствующих GDPR.',
            p4: '10.4 Пользователи имеют право запрашивать удаление своих данных, если их хранение не требуется по закону (например, законы о бухгалтерском учете).'
        },
        modifications: {
            title: 'ИЗМЕНЕНИЯ УСЛОВИЙ',
            p1: '11.1 SafePocket оставляет за собой право изменять эти условия в любое время. Обновления будут сообщаться через платформу.'
        },
        governingLaw: {
            title: 'ПРИМЕНИМОЕ ПРАВО',
            p1: '12.1 Эти условия регулируются законодательством Эстонии. Споры разрешаются в Харьюском уездном суде, если не урегулированы мирным путем.'
        },
        contact: {
            title: 'Контакты: '
        }
    },
    dispute: {
        title: 'Спор',
        reason: 'Причина',
        active: 'Активен',
        clickToView: 'Нажмите для просмотра',
        activeDisputes: 'Активные споры',
        regularChats: 'Обычные чаты',
        adminMessagePlaceholder: 'Введите ваше сообщение как администратор...',
        systemMessage: 'Системное сообщение',
        disputeOpened: 'Спор открыт',
        disputeCancelled: 'Спор отменен',
        adminJoined: 'Администратор присоединился',
        safePocketAgentJoined: 'Агент SafePocket присоединился к чату для помощи в разрешении спора.',
        openedAt: 'Открыт:',
        closedAt: 'Закрыт:',
        admin: 'Администратор',
        opened: 'Открыт',
        cancelled: 'Отменен',
        join: 'Присоединиться',
        leave: 'Покинуть',
        cancelDispute: 'Отменить спор',
        cancelError: 'Ошибка отмены спора',
        cancelSuccess: 'Спор успешно отменен',
        openDispute: 'Открыть спор',
        infoMessage: 'Если у вас возникла проблема с этой транзакцией, которую невозможно решить напрямую с другой стороной, вы можете открыть спор. Администратор вмешается, чтобы помочь решить проблему. Споры можно открывать, как только обе стороны подтвердят транзакцию и до тех пор, пока покупатель не подтвердит получение. При необходимости вы можете открыть несколько споров.',
        transactionInDispute: {
            title: '⚠️ Транзакция в споре',
            message: 'Эта транзакция в настоящее время находится в споре. Администратор обрабатывает дело.',
            statusBeforeDispute: 'Статус до спора:',
            openedBy: 'Спор открыт:',
            me: 'вами',
            otherParty: 'другой стороной',
            reason: 'Причина:',
            openedDate: 'Открыт:',
            description: 'Шаги транзакции показаны только для справки и не могут быть развернуты во время процесса спора.'
        },
        selectReason: 'Выберите общую причину или напишите свою:',
        reasonLabel: 'Причина спора',
        reasonPlaceholder: 'Пожалуйста, подробно опишите проблему с этой транзакцией...',
        warning: {
            title: 'Важное уведомление',
            message: 'Открытие спора приостановит транзакцию и уведомит администратора. Открывайте спор только в том случае, если вы не можете решить проблему напрямую с другой стороной.'
        },
        reasons: {
            notReceived: 'Я не получил товар',
            differentProduct: 'Полученный товар отличается от описанного',
            damaged: 'Товар был поврежден во время доставки',
            notAsDescribed: 'Товар не соответствует описанию',
            sellerUnresponsive: 'Продавец не отвечает на сообщения',
            paymentIssue: 'Возникла проблема с оплатой',
            other: 'Другое (пожалуйста, укажите)'
        },
        disputeMessage: 'Новое сообщение в споре',
        viewDispute: 'Посмотреть спор',
        status: {
            open: 'Открыт',
            in_progress: 'В процессе',
            resolved: 'Разрешен',
            cancelled: 'Отменен'
        },
        assignedTo: 'Назначен',
        adminModeActive: 'Режим администратора активен',
        cancel: 'Отменить спор',
        cancelConfirmTitle: 'Отменить спор?',
        cancelConfirmMessage: 'Вы уверены, что хотите отменить этот спор? Это действие нельзя отменить, и транзакция вернется в свое предыдущее состояние.',
    },
    deleteAccount: {
        title: 'Удалить аккаунт',
        warningTitle: 'Предупреждение об удалении аккаунта',
        warningDescription: 'Это действие навсегда удалит ваш аккаунт и все связанные с ним данные. Этот процесс нельзя отменить после его завершения. Ваш аккаунт будет запланирован к удалению, в течение которых вы можете отменить запрос, войдя в систему.',
        requirementsTitle: 'Требования перед удалением',
        noOpenTransactions: 'Нет открытых транзакций',
        openTransactionsDescription: 'Все ваши транзакции должны быть завершены, отменены или просрочены, прежде чем вы сможете удалить свой аккаунт.',
        openTransactions: 'открытых транзакций',
        zeroWalletBalance: 'Нулевой баланс кошелька',
        walletBalanceDescription: 'Вы должны вывести все средства со своего кошелька перед удалением аккаунта.',
        requestDeletion: 'Запросить удаление аккаунта',
        verificationTitle: 'Требуется подтверждение по электронной почте',
        verificationDescription: 'Мы отправили код подтверждения на ваш адрес электронной почты. Пожалуйста, введите код, чтобы подтвердить ваш запрос на удаление аккаунта.',
        verificationCode: 'Код подтверждения',
        enterCode: 'Введите 6-значный код',
        confirmDeletion: 'Подтвердить запрос на удаление',
        deletionScheduled: 'Удаление аккаунта запланировано',
        deletionScheduledDescription: 'Ваш аккаунт запланирован к удалению. Вы получите подтверждающее письмо, как только удаление будет завершено.',
        daysRemaining: 'осталось дней',
        countdownDescription: 'Ваш аккаунт будет навсегда удален по истечении этого периода, если вы не отмените запрос.',
        cancellationInfo: 'Информация об отмене',
        cancellationDescription: 'Вы можете отменить этот запрос на удаление в любое время, войдя в свой аккаунт. Просто снова посетите эту страницу и нажмите "Отменить запрос на удаление".',
        cancelDeletion: 'Отменить запрос на удаление'
    },
    review: {
        title: 'Страница отзыва пользователя',
        submit: 'Отправить',
        tryLater: 'Попробовать позже',
        submitted: 'Отзыв успешно отправлен!',
        error: 'Ошибка при отправке отзыва. Пожалуйста, попробуйте еще раз.',
        alreadySubmitted: 'Вы уже оставили отзыв для этой транзакции.',
        alreadySubmittedDesc: 'Спасибо за ваш отзыв! Ваш отзыв был успешно отправлен.',
        errorChecking: 'Ошибка проверки возможности оставить отзыв. Пожалуйста, попробуйте еще раз.',
        reliability: 'Надежность: Насколько надежен был пользователь в выполнении согласованных условий транзакции?',
        communication: 'Коммуникация: Насколько хорошо пользователь общался на протяжении всей транзакции?',
        quality: 'Качество: Насколько вы были удовлетворены качеством товара/услуги?',
        timeliness: 'Своевременность: Насколько своевременно пользователь выполнил свою часть транзакции?',
        notification: {
            title: 'Запрос на отзыв',
            message: 'Ваша транзакция завершена. Пожалуйста, оставьте отзыв, чтобы помочь другим пользователям.',
            action: 'Оставить отзыв'
        }
    },
    tour: {
        skip: "Пропустить тур",
        finish: "Завершить",
        dashboard: {
            welcome: {
                title: "Добро пожаловать в SafePocket!",
                description: "Давайте совершим быстрый тур, чтобы помочь вам начать работу с нашей безопасной платформой транзакций."
            },
            balance: {
                title: "Баланс вашего кошелька",
                description: "Здесь вы можете видеть текущий баланс вашего кошелька. Вы можете пополнить средства или вывести деньги отсюда."
            },
            createTransaction: {
                title: "Создать новую транзакцию",
                description: "Нажмите здесь, чтобы создать новую безопасную транзакцию. Вы можете безопасно покупать или продавать товары с защитой эскроу."
            },
            transactions: {
                title: "Недавние транзакции",
                description: "Просматривайте историю ваших транзакций и отслеживайте прогресс текущих транзакций."
            }
        },
        wallet: {
            balance: {
                title: "Баланс кошелька",
                description: "Ваш доступный баланс отображается здесь. Это деньги, которые вы можете использовать для транзакций или вывести на банковский счет."
            },
            deposit: {
                title: "Пополнить счет",
                description: "Добавьте деньги в ваш кошелек, используя различные способы оплаты, включая банковский перевод и оплату по счету."
            },
            withdraw: {
                title: "Вывести средства",
                description: "Переведите деньги с вашего кошелька на ваш зарегистрированный банковский счет. Выводы обрабатываются в течение 1-3 рабочих дней."
            },
            transactions: {
                title: "История транзакций",
                description: "Просмотрите все ваши транзакции кошелька, включая пополнения, выводы и платежи за транзакции."
            }
        },
        transaction: {
            create: {
                title: "Создать транзакцию",
                description: "Начните с ввода данных о товаре, выбора вашей роли (покупатель/продавец) и настройки информации о доставке."
            },
            product: {
                title: "Информация о товаре",
                description: "Введите название товара, категорию, цену и любые соответствующие ссылки или описания."
            },
            parties: {
                title: "Стороны транзакции",
                description: "Выберите, покупаете ли вы или продаете, и добавьте другую сторону в вашу транзакцию."
            },
            delivery: {
                title: "Настройки доставки",
                description: "Настройте детали доставки, адрес доставки и важные сроки для вашей транзакции."
            }
        },
        "transaction-product": {
            create: {
                title: "Добро пожаловать в создание транзакции",
                description: "Давайте пошагово пройдем через создание новой безопасной транзакции."
            },
            title: {
                title: "Название товара",
                description: "Введите четкое и описательное название товара. Это поможет другой стороне лучше понять, что продается или покупается."
            },
            category: {
                title: "Категория товара",
                description: "Выберите подходящую категорию для вашего товара. Это поможет организовать и найти вашу транзакцию."
            },
            link: {
                title: "Ссылка на товар (необязательно)",
                description: "Добавьте ссылку на оригинальный товар в магазине или на интернет-платформе. Это поможет другой стороне проверить подлинность товара."
            },
            price: {
                title: "Цена товара",
                description: "Введите цену товара. Эта сумма будет заморожена на счете эскроу до завершения транзакции."
            }
        },
        "transaction-parties": {
            parties: {
                title: "Выберите стороны транзакции",
                description: "Выберите вашу роль и добавьте другую сторону в вашу транзакцию, или сделайте её публичной для присоединения любого."
            }
        },
        "transaction-delivery": {
            address: {
                title: "Адрес доставки",
                description: "Установите адрес, куда будет доставлен товар. Эта информация необходима для обеспечения безопасной доставки."
            },
            shipping: {
                title: "Службы доставки",
                description: "Выберите поставщика доставки и установите время, когда товар будет отправлен после подтверждения оплаты."
            },
            timeToConfirm: {
                title: "Время на подтверждение",
                description: "Установите, сколько времени у покупателя есть для подтверждения получения товара после доставки. После этого времени транзакция будет автоматически завершена."
            },
            paymentDeadline: {
                title: "Срок оплаты",
                description: "Установите максимальное время, в течение которого покупатель может произвести оплату после подтверждения транзакции. После этого времени транзакция будет автоматически отменена."
            },
            description: {
                title: "Дополнительное описание и файлы",
                description: "Добавьте более подробное описание товара, инструкции по использованию или изображения товара, чтобы помочь другой стороне."
            }
        },
        transactionDetail: {
            status: {
                title: "Статус транзакции",
                description: "Отслеживайте текущий статус вашей транзакции и смотрите, какие действия необходимы далее."
            },
            chat: {
                title: "Чат с другой стороной",
                description: "Безопасно общайтесь с покупателем или продавцом через нашу встроенную систему сообщений."
            },
            timeline: {
                title: "Временная линия транзакции",
                description: "Следите за пошаговым прогрессом вашей транзакции от подтверждения до завершения."
            },
            actions: {
                title: "Действия транзакции",
                description: "Используйте эти кнопки для подтверждения платежей, отметки товаров как отправленных или подтверждения доставки."
            }
        },
        profile: {
            personal: {
                title: "Личная информация / Информация о компании",
                description: "Заполните ваш профиль личными данными. Подтвержденная информация увеличивает ваши лимиты транзакций."
            },
            verification: {
                title: "Верификация личности",
                description: "Подтвердите вашу личность, чтобы разблокировать более высокие лимиты транзакций и получить доверие других пользователей."
            },
            level: {
                title: "Уровень пользователя",
                description: "Ваш текущий уровень пользователя определяет ваши лимиты транзакций и доступные функции."
            },
            security: {
                title: "Безопасность аккаунта",
                description: "Управляйте вашим паролем, PIN-кодом и настройками двухфакторной аутентификации для максимальной безопасности."
            }
        },
        verification: {
            documents: {
                title: "Загрузка документов",
                description: "Загрузите четкие фотографии ваших документов удостоверяющих личность. Используйте хорошее освещение и убедитесь, что все детали видны."
            },
            selfie: {
                title: "Верификация селфи",
                description: "Запишите короткое видео, произнося отображаемую фразу. Это помогает нам безопасно подтвердить вашу личность."
            },
            status: {
                title: "Статус верификации",
                description: "Отслеживайте прогресс вашей верификации. Большинство верификаций обрабатывается в течение 24-48 часов."
            }
        }
    },
    discountCodes: {
        title: "Коды скидок",

        enterCode: "Ввести код скидки",
        codePlaceholder: "Введите ваш код скидки здесь",
        validate: "Проверить",
        usageHistory: "История использования",
        noHistory: "Коды скидок еще не использовались",
        validUntil: "Действует до",
        discountApplied: "Скидка успешно применена",
        codeClaimed: "Код скидки успешно получен",
        invalidCode: "Недействительный код скидки",
        codeExpired: "Этот код скидки истек",
        codeNotAvailable: "Этот код скидки недоступен для вас",
        notAuthorized: "Этот код скидки недоступен для вас для получения",
        alreadyUsed: "Вы уже использовали этот код скидки",
        alreadyClaimed: "Вы уже получили этот код скидки",
        validationError: "Произошла ошибка при проверке кода",
        myCodes: "Мои коды скидок",
        noMyCodes: "У вас пока нет кодов скидок",
        discount: "скидка",
        usageCount: "Количество использований",
        viewUsage: "Посмотреть использование",
        usageFor: "Использование для",
        noUsageForCode: "Использование для этого кода не найдено",
        transaction: "Транзакция"
    },
    twoFactorVerification: "Двухфакторная аутентификация",
    codeExpiresIn: "Код истекает через",
    resendCodeIn: "Отправить код повторно через",
    verificationSuccess: {
        title: "Верификация успешно подтверждена",
        description: "Ваш уровень пользователя был повышен до {level}",
        capabilities: "Вы можете:",
        capabilitiesList: {
            canCreateTransactions: "Создавать новые транзакции",
            canJoinTransactions: "Присоединяться к существующим транзакциям",
            canWithdrawFunds: "Выводить средства из кошелька",
            maxTransactionAmount: "Максимальная сумма транзакции {amount}",
            maxOpenTransactions: "Максимум {count} открытых транзакций",
            unlimitedTransactions: "Неограниченное количество открытых транзакций",
            noAmountLimit: "Нет ограничения на сумму транзакции"
        }
    },
    invite: {
        title: "Пригласить друга",
        subtitle: "Отправьте приглашение присоединиться к SafePocket",
        emailLabel: "Email друга",
        send: "Отправить приглашение",
        sending: "Отправка...",
        success: "Приглашение успешно отправлено"
    },
    emails: {
        common: {
            safePocket: "SafePocket",
            logoAlt: "Логотип SafePocket",
            allRightsReserved: "Все права защищены",
            automatedMessage: "Это автоматическое сообщение от SafePocket. Пожалуйста, не отвечайте на это письмо.",
            contactSupport: "Если у вас есть вопросы, пожалуйста, свяжитесь с нашей службой поддержки.",
            sentTo: "Это письмо было отправлено на :email",
            copyright: "© :year SafePocket. Все права защищены."
        },
        emailVerification: {
            subject: "Подтвердите ваш email - SafePocket",
            title: "Добро пожаловать в SafePocket!",
            greeting: "Привет, :name,",
            message: "Спасибо за регистрацию в SafePocket! Чтобы завершить регистрацию и начать использовать наш безопасный кошелек, пожалуйста, подтвердите ваш email адрес, нажав на кнопку ниже:",
            verifyButton: "Подтвердить Email",
            linkFallback: "Если кнопка не работает, вы можете скопировать и вставить эту ссылку в браузер:",
            expiration: "Эта ссылка для подтверждения истечет через 60 минут по соображениям безопасности.",
            ignoreMessage: "Если вы не создавали аккаунт в SafePocket, вы можете безопасно проигнорировать это письмо."
        },
        transactionNotification: {
            subject: "Уведомление о транзакции - SafePocket",
            title: "Уведомление о транзакции",
            greeting: "Уважаемый(ая) :name,",
            transactionDetails: "Детали транзакции",
            product: "Товар",
            category: "Категория",
            condition: "Состояние",
            createdBy: "Создано",
            createdAt: "Создано в",
            buyer: "Покупатель",
            seller: "Продавец",
            amount: "Сумма",
            servicePrice: "Цена услуги",
            serviceDescription: "Описание услуги",
            transactionDescription: "Описание транзакции"
        },
        transactionInvoice: {
            subject: "Счет на оплату транзакции - SafePocket",
            title: "Счет на оплату транзакции",
            greeting: "Уважаемый(ая) :name,",
            message: "Спасибо за выбор оплаты по счету для вашей транзакции. Ниже вы найдете детали вашего счета на оплату:",
            invoiceDetails: "Детали счета",
            invoiceNumber: "Описание платежа",
            date: "Дата",
            customer: "Клиент",
            email: "Email",
            totalAmount: "Общая сумма",
            description: "Описание",
            status: "Статус",
            expires: "Истекает",
            paymentFor: "Оплата за транзакцию #:reference",
            paymentSummary: "Сводка платежа",
            productPrice: "Цена товара",
            platformFee: "Комиссия платформы",
            shippingCost: "Стоимость доставки",
            paymentInstructions: "Инструкции по оплате",
            paymentAmount: "Для завершения оплаты транзакции, пожалуйста, переведите сумму €:amount на наш банковский счет, используя номер счета :invoiceNumber в качестве ссылки.",
            availableAccounts: "Доступные банковские счета",
            accountHolder: "Владелец счета",
            accountNumber: "Номер счета",
            swiftBic: "SWIFT/BIC",
            currency: "Валюта",
            defaultAccount: "Счета по умолчанию",
            processingMessage: "Как только мы получим ваш платеж, транзакция будет автоматически обработана, и продавцу будет отправлено уведомление о доставке товара.",
            contactSupport: "Если у вас есть вопросы по этому счету или транзакции, пожалуйста, обратитесь в нашу службу поддержки."
        },
        discountCode: {
            subject: "Специальный код скидки - SafePocket",
            title: "Специальный код скидки!",
            greeting: "Привет, :name, у вас есть специальное предложение!",
            discountPercentage: "% СКИДКА",
            useCode: "Используйте этот код, чтобы получить скидку!",
            limitedTime: "Ограниченное по времени предложение!",
            validUntil: "Этот код действителен до :date",
            limitedUsage: "Ограниченное использование!",
            maxUsage: "Этот код можно использовать до :count раз",
            howToUse: "Как использовать:",
            step1: "Перейдите в Профиль → Настройки → Коды скидок",
            step2: "Введите код: :code",
            step3: "Нажмите \"Проверить\", чтобы получить скидку",
            step4: "Используйте его в следующей транзакции!",
            claimButton: "Получить скидку сейчас!"
        },
        adminJoinedDispute: {
            subject: "Агент SafePocket назначен - Спор #:disputeId",
            title: "Агент SafePocket назначен",
            greeting: "Здравствуйте, :name,",
            message: "Хорошие новости! Агент SafePocket присоединился к вашему спору и поможет решить проблему.",
            agentJoined: "Агент SafePocket присоединился к вашему спору",
            agentDescription: "Наша служба поддержки теперь активно работает над вашим делом и поможет достичь справедливого решения.",
            disputeDetails: "Детали спора",
            disputeId: "ID спора",
            transactionId: "ID транзакции",
            product: "Товар",
            disputeReason: "Причина спора",
            assignedAgent: "Назначенный агент",
            whatHappensNext: "Что происходит дальше?",
            step1: "Агент SafePocket рассмотрит ваш спор и детали транзакции",
            step2: "Вы можете продолжать общаться с другой стороной и агентом",
            step3: "Агент может запросить дополнительную информацию или разъяснения",
            step4: "Агент будет работать над справедливым решением для всех сторон",
            step5: "Вы будете получать уведомления о любых обновлениях или сообщениях агента",
            continueChat: "Продолжить чат",
            important: "Важно",
            importantMessage: "Пожалуйста, продолжайте общаться уважительно и предоставляйте любую запрошенную информацию своевременно, чтобы помочь быстро решить этот спор.",
            contactSupport: "Если у вас есть срочные проблемы, вы можете обратиться к нашей службе поддержки напрямую.",
            emailFooter: "Это письмо было отправлено SafePocket относительно спора #:disputeId",
            visitSafePocket: "Посетить SafePocket",
            contactSupportLink: "Связаться с поддержкой",
            copyright: "© :year SafePocket. Все права защищены."
        },
        withdrawalRequest: {
            subject: "Запрос на вывод средств - SafePocket",
            title: "Запрос на вывод средств",
            greeting: "Уважаемый(ая) :name,",
            message: "Ваш запрос на вывод средств был успешно отправлен.",
            amount: "Сумма",
            method: "Метод",
            status: "Статус",
            reference: "Ссылка",
            submittedAt: "Отправлено в",
            processingTime: "Время обработки",
            note: "Примечание"
        },
        withdrawalApproved: {
            subject: "Вывод средств одобрен - SafePocket",
            title: "Вывод средств одобрен",
            greeting: "Уважаемый(ая) :name,",
            message: "Ваш запрос на вывод средств был одобрен и обработан.",
            amount: "Сумма",
            method: "Метод",
            reference: "Ссылка",
            processedAt: "Обработано в"
        },
        withdrawalRejected: {
            subject: "Вывод средств отклонен - SafePocket",
            title: "Вывод средств отклонен",
            greeting: "Уважаемый(ая) :name,",
            message: "Ваш запрос на вывод средств был отклонен.",
            reason: "Причина",
            amount: "Сумма",
            method: "Метод",
            reference: "Ссылка",
            rejectedAt: "Отклонено в"
        },
        disputeOpened: {
            subject: "Открыт спор - SafePocket",
            title: "Открыт спор",
            greeting: "Уважаемый(ая) :name,",
            message: "Спор был открыт для транзакции #:reference.",
            disputeId: "ID спора",
            reason: "Причина",
            description: "Описание",
            openedBy: "Открыт",
            openedAt: "Открыт в"
        },
        disputeClosed: {
            subject: "Спор закрыт - SafePocket",
            title: "Спор закрыт",
            greeting: "Уважаемый(ая) :name,",
            message: "Спор для транзакции #:reference был закрыт.",
            disputeId: "ID спора",
            resolution: "Решение",
            closedBy: "Закрыт",
            closedAt: "Закрыт в"
        },
        supportTicketReply: {
            subject: "Ответ на тикет поддержки - SafePocket",
            title: "Ответ на тикет поддержки",
            greeting: "Уважаемый(ая) :name,",
            message: "Вы получили ответ на ваш тикет поддержки.",
            ticketId: "ID тикета",
            subject: "Тема",
            reply: "Ответ",
            repliedBy: "Ответил",
            repliedAt: "Ответ дан в"
        },
        passwordChanged: {
            subject: "Пароль изменен - SafePocket",
            title: "Пароль изменен",
            greeting: "Уважаемый(ая) :name,",
            message: "Ваш пароль был успешно изменен.",
            changedAt: "Изменен в",
            device: "Устройство",
            location: "Местоположение",
            securityNote: "Если вы не вносили это изменение, немедленно свяжитесь с нашей службой поддержки."
        },
        newDeviceLogin: {
            subject: "Вход с нового устройства - SafePocket",
            title: "Вход с нового устройства",
            greeting: "Уважаемый(ая) :name,",
            message: "Мы обнаружили вход с нового устройства.",
            device: "Устройство",
            location: "Местоположение",
            ipAddress: "IP адрес",
            loginTime: "Время входа",
            securityNote: "Если это были не вы, немедленно защитите свой аккаунт."
        },
        userSuspended: {
            subject: "Аккаунт заблокирован - SafePocket",
            title: "Аккаунт заблокирован",
            greeting: "Уважаемый(ая) :name,",
            importantNotice: "Важное уведомление",
            suspensionNotice: "Ваш аккаунт SafePocket заблокирован, и вы не сможете получить доступ к платформе до дальнейшего уведомления.",
            message: "К сожалению, мы должны сообщить вам, что ваш аккаунт SafePocket был заблокирован из-за нарушения наших условий обслуживания или правил сообщества.",
            reasonForSuspension: "Причина блокировки",
            whatThisMeans: "Что это означает",
            cannotLogin: "Вы не сможете войти в свой аккаунт",
            cannotTransact: "Вы не сможете создавать или участвовать в транзакциях",
            balanceSecure: "Баланс вашего аккаунта остается в безопасности",
            noNotifications: "Вы не будете получать уведомления платформы",
            walletBalance: "Текущий баланс вашего кошелька",
            appealInstructions: "Если вы считаете, что эта блокировка была сделана по ошибке, или если вы хотите обжаловать это решение, немедленно свяжитесь с нашей службой поддержки.",
            appreciation: "Мы серьезно относимся к безопасности аккаунтов и целостности платформы, и мы ценим ваше понимание.",
            reason: "Причина",
            suspendedAt: "Заблокирован в",
            contactSupport: "Пожалуйста, свяжитесь с нашей службой поддержки для получения дополнительной информации."
        },
        userUnsuspended: {
            subject: "Аккаунт восстановлен - SafePocket",
            title: "Аккаунт восстановлен",
            greeting: "Уважаемый(ая) :name,",
            goodNews: "Хорошие новости",
            accountRestored: "Ваш аккаунт SafePocket восстановлен, и теперь вы снова можете получить доступ к платформе.",
            message: "Мы рады сообщить вам, что ваш аккаунт SafePocket разблокирован, и теперь вы можете войти в систему и использовать все функции платформы.",
            walletBalance: "Текущий баланс вашего кошелька",
            whatYouCanDo: "Что вы можете делать сейчас",
            canLogin: "Вы можете войти в свой аккаунт",
            canTransact: "Вы можете создавать и участвовать в транзакциях",
            canWithdraw: "Вы можете выводить средства из своего кошелька",
            fullAccess: "У вас есть полный доступ ко всем функциям платформы",
            thankYou: "Спасибо за ваше терпение в течение этого процесса. Мы ценим ваше понимание и с нетерпением ждем возможности снова обслуживать вас."
        },
        sellerPaymentNotification: {
            subject: "Платеж получен - SafePocket",
            title: "Платеж получен!",
            subtitle: "Ваш покупатель завершил платеж",
            greeting: "Привет, :name,",
            message: "Отличные новости! :buyer успешно завершил платеж за вашу транзакцию. Платеж был обработан и теперь надежно удерживается на условном депонировании. Пора :action для завершения транзакции.",
            transactionDetails: "Детали транзакции",
            transactionId: "ID транзакции",
            service: "Услуга",
            product: "Товар",
            client: "Клиент",
            buyer: "Покупатель",
            paymentDate: "Дата платежа",
            importantNextSteps: "⚠️ Важные следующие шаги",
            startService: "Начать услугу:",
            startServiceText: "Пожалуйста, начните услугу для завершения транзакции.",
            shipProduct: "Отправить товар:",
            shipProductText: "Пожалуйста, отправьте товар по адресу покупателя в согласованные сроки.",
            updateTracking: "Обновить отслеживание:",
            updateTrackingText: "После :action обновите информацию об отслеживании в панели управления транзакциями.",
            paymentRelease: "Выпуск платежа:",
            paymentReleaseText: "Ваш платеж будет выпущен на ваш кошелек после :confirmation.",
            viewTransaction: "Просмотреть транзакцию",
            contactClient: "Связаться с клиентом",
            contactBuyer: "Связаться с покупателем",
            deliveryAddress: "Адрес доставки",
            deliveryAddressText: "Адрес будет предоставлен покупателем",
            supportMessage: "Если у вас есть вопросы о доставке или нужна помощь, пожалуйста, не стесняйтесь обращаться в нашу службу поддержки.",
            needHelp: "Нужна помощь?",
            supportEmail: "Свяжитесь с нашей службой поддержки по адресу support@safepocket.com",
            helpCenter: "Или посетите наш центр помощи для получения рекомендаций по доставке",
            footer: "Это автоматическое письмо от SafePocket. Пожалуйста, не отвечайте на это письмо.",
            copyright: "© :year SafePocket. Все права защищены."
        },
        newDeviceLogin: {
            subject: "Обнаружен вход с нового устройства - SafePocket",
            title: "Обнаружен вход с нового устройства",
            greeting: "Привет, :name,",
            message: "Мы обнаружили вход в ваш аккаунт SafePocket с нового устройства или браузера.",
            deviceInformation: "📱 Информация об устройстве",
            deviceName: "Название устройства",
            deviceType: "Тип устройства",
            operatingSystem: "Операционная система",
            browser: "Браузер",
            ipAddress: "IP-адрес",
            location: "Местоположение",
            loginTime: "Время входа",
            securityNotice: "🛡️ Уведомление о безопасности",
            securityMessage: "Если вы узнаете этот вход, никаких действий не требуется. Если вы не авторизовали этот вход, пожалуйста:",
            action1: "Немедленно смените пароль",
            action2: "Проверьте активность вашего аккаунта",
            action3: "Обратитесь в нашу службу поддержки, если у вас есть опасения",
            reviewSecuritySettings: "Проверить настройки безопасности",
            manageDevices: "Управление устройствами",
            footer: "Это автоматическое уведомление о безопасности от SafePocket. Пожалуйста, не отвечайте на это письмо.",
            copyright: "© :year SafePocket. Все права защищены."
        },
        disputeOpened: {
            subject: "Открыт спор - SafePocket",
            title: "⚠️ Открыт спор",
            greeting: "Привет, :name,",
            message: "Был открыт спор по одной из ваших транзакций. Это требует вашего немедленного внимания.",
            transactionDetails: "📋 Детали транзакции",
            transactionId: "ID транзакции",
            productService: "Товар/Услуга",
            amount: "Сумма",
            disputeId: "ID спора",
            opened: "Открыт",
            disputeInitiatedBy: "👤 Спор инициирован",
            buyer: "Покупатель",
            seller: "Продавец",
            reasonForDispute: "📝 Причина спора",
            important: "Важно:",
            importantMessage: "Этот спор временно приостановил вашу транзакцию. Пожалуйста, ответьте быстро, чтобы помочь быстро и справедливо решить этот вопрос.",
            whatYouShouldDoNext: "🎯 Что вам следует делать дальше",
            step1: "Проверьте детали спора и предоставленную причину",
            step2: "Присоединитесь к чату спора для общения с другой стороной",
            step3: "Предоставьте любую релевантную информацию или доказательства в поддержку вашего дела",
            step4: "Отвечайте профессионально и работайте над решением",
            step5: "Ждите присоединения поддержки SafePocket, если нужна медиация",
            viewDisputeRespond: "💬 Просмотреть спор и ответить",
            needHelp: "Нужна помощь?",
            needHelpMessage: "Если у вас есть вопросы об этом споре или нужна помощь, пожалуйста, обратитесь в нашу службу поддержки. Мы здесь, чтобы помочь обеспечить справедливое решение для всех сторон.",
            footerMessage: "Это письмо было отправлено относительно спора #:disputeId для транзакции #:transactionId",
            visitSafePocket: "Посетить SafePocket",
            contactSupport: "Связаться с поддержкой",
            copyright: "© :year SafePocket. Все права защищены."
        },
        disputeClosed: {
            subject: "Спор закрыт - SafePocket",
            title: "✅ Спор закрыт",
            greeting: "Привет, :name,",
            message: "Ваш спор был закрыт администратором SafePocket. Транзакция теперь может продолжаться нормально.",
            goodNews: "Хорошие новости:",
            goodNewsMessage: "Ваш спор был решен, и статус транзакции был восстановлен до предыдущего состояния.",
            transactionDetails: "📋 Детали транзакции",
            transactionId: "ID транзакции",
            productService: "Товар/Услуга",
            amount: "Сумма",
            disputeId: "ID спора",
            closed: "Закрыт",
            closedByAgent: "👨‍💼 Закрыт агентом SafePocket",
            supportAgent: "Агент поддержки SafePocket",
            reasonForClosing: "📝 Причина закрытия",
            currentStatus: "📊 Текущий статус",
            disputeClosedStatus: "Спор закрыт - Транзакция возобновлена",
            statusMessage: "Транзакция была восстановлена до предыдущего статуса и теперь может продолжаться нормально.",
            whatHappensNext: "🎯 Что происходит дальше?",
            step1: "Транзакция продолжается с того места, где была до спора",
            step2: "Обе стороны могут продолжать обычную деятельность по транзакции",
            step3: "Никаких дальнейших действий не требуется относительно этого спора",
            step4: "Если у вас есть вопросы, вы все еще можете обратиться в нашу службу поддержки",
            step5: "Будущие споры все еще могут быть открыты при необходимости",
            viewTransactionDetails: "📋 Просмотреть детали транзакции",
            thankYou: "Спасибо за терпение",
            thankYouMessage: "во время процесса разрешения спора. Мы ценим ваше понимание и сотрудничество.",
            footerMessage: "Это письмо было отправлено относительно спора #:disputeId для транзакции #:transactionId",
            visitSafePocket: "Посетить SafePocket",
            contactSupport: "Связаться с поддержкой",
            copyright: "© :year SafePocket. Все права защищены."
        },
        walletInvoice: {
            subject: "Счет на пополнение кошелька - SafePocket",
            title: "Счет на пополнение кошелька",
            greeting: "Уважаемый(ая) :name,",
            message: "Спасибо за ваш запрос на пополнение кошелька. Ниже вы найдете детали вашего счета:",
            invoiceDetails: "Детали счета",
            invoiceNumber: "Описание платежа",
            date: "Дата",
            customer: "Клиент",
            email: "Email",
            amount: "Сумма",
            description: "Описание",
            descriptionText: "Пополнение SafePocket кошелька",
            status: "Статус",
            expires: "Истекает",
            paymentInstructions: "Инструкции по оплате",
            paymentAmount: "Для завершения пополнения, пожалуйста, переведите сумму €:amount на наш банковский счет, используя номер счета :invoiceNumber в качестве ссылки.",
            availableAccounts: "Доступные банковские счета",
            accountHolder: "Владелец счета",
            accountNumber: "Номер счета",
            swiftBic: "SWIFT/BIC",
            currency: "Валюта",
            defaultAccount: "Счета по умолчанию",
            autoCredit: "Как только мы получим ваш платеж, ваш кошелек будет автоматически пополнен на сумму депозита.",
            contactSupport: "Если у вас есть вопросы по этому счету, пожалуйста, обратитесь в нашу службу поддержки."
        },
        socialLoginNotification: {
            subject: "Уведомление о входе через :provider - SafePocket",
            welcomeTitle: "Добро пожаловать в SafePocket!",
            loginDetectedTitle: "Обнаружен вход через :provider",
            greeting: "Привет, :name,",
            firstLoginMessage: "Ваш аккаунт SafePocket был успешно создан, и вы вошли в систему, используя свой аккаунт :provider.",
            loginMessage: "Вы успешно вошли в SafePocket, используя свой аккаунт :provider.",
            accountCreatedTitle: "Аккаунт успешно создан!",
            accountCreatedMessage: "Ваш аккаунт настроен с вашими учетными данными :provider. Теперь вы можете пользоваться всеми функциями SafePocket!",
            loginDetails: "Детали входа",
            account: "Аккаунт",
            loginMethod: "Способ входа",
            loginTime: "Время входа",
            accountStatus: "Статус аккаунта",
            newlyCreated: "Недавно создан",
            securityNotice: "Уведомление о безопасности",
            securityMessage: "Если вы не авторизовали этот вход, пожалуйста, немедленно обратитесь в нашу службу поддержки для защиты вашего аккаунта. Безопасность вашего аккаунта - наш приоритет.",
            automatedMessage: "Это автоматическое уведомление о безопасности от SafePocket. Пожалуйста, не отвечайте на это письмо."
        }
    },
    pdfs: {
        transactionReceipt: {
            title: "Квитанция о транзакции",
            receiptNumber: "Номер квитанции",
            paymentMethod: "Способ оплаты",
            paymentDate: "Дата оплаты",
            productDetails: "Детали товара",
            serviceDetails: "Детали услуги",
            category: "Категория",
            transactionId: "ID транзакции",
            deliveryAddress: "Адрес доставки",
            paymentSummary: "Сводка платежа",
            productPrice: "Цена товара",
            servicePrice: "Цена услуги",
            shippingCost: "Стоимость доставки",
            shippingCostPaidByYou: "Стоимость доставки (Оплачиваете вы)",
            platformFee: "Комиссия платформы",
            platformFeeDeducted: "Комиссия платформы (Удержана)",
            serviceFee: "Комиссия за услугу",
            amountReceived: "Полученная сумма",
            totalAmount: "Общая сумма",
            paymentDetails: "Детали платежа",
            walletTransactionId: "ID транзакции кошелька",
            paymentStatus: "Статус платежа",
            processedAt: "Обработано",
            completed: "Завершено",
            footerMessage: "Это официальная квитанция от SafePocket. Пожалуйста, сохраните этот документ для ваших записей.",
            footerContact: "По любым вопросам обращайтесь к нам по адресу",
            footerThankYou: "Спасибо за использование SafePocket!"
        },
        walletInvoice: {
            paymentDescription: "Описание платежа",
            orderDate: "Дата заказа",
            customerInformation: "Информация о клиенте",
            customerDetails: "Детали клиента",
            name: "Имя",
            email: "Электронная почта",
            phone: "Телефон",
            location: "Местоположение",
            depositDetails: "Детали депозита",
            description: "Описание",
            amount: "Сумма",
            walletDeposit: "Депозит в кошелек",
            depositToWallet: "Депозит в кошелек SafePocket",
            userId: "ID пользователя",
            total: "Итого",
            totalInWords: "Общая сумма словами: :amount евро.",
            paymentInformation: "Информация об оплате",
            bank: "Банк",
            accountHolder: "Владелец счета",
            accountNumber: "Номер счета",
            swiftBic: "SWIFT/BIC",
            currency: "Валюта",
            footerMessage: "SafePocket - продукт DigiXpress OÜ, зарегистрированного в Эстонии",
            importantNotes: "Важные примечания",
            paymentInstruction: "Инструкция по оплате:",
            paymentInstructionText: "При совершении платежа, пожалуйста, укажите номер счета в описании платежа.",
            processingTime: "Время обработки:",
            processingTimeText: "Ваш кошелек будет пополнен в течение 1-2 рабочих дней после получения платежа.",
            support: "Поддержка:",
            supportText: "Если у вас есть вопросы по этому депозиту, пожалуйста, обратитесь в нашу службу поддержки",
            security: "Безопасность:",
            securityText: "Все депозиты обрабатываются безопасно, и ваши средства будут доступны в вашем кошельке SafePocket после подтверждения платежа.",
            invoiceGenerated: "Этот счет был сгенерирован автоматически",
            copyright: "Все права защищены.",
            reference: "Описание платежа"
        },
        transactionInvoice: {
            paymentDescription: "Описание платежа",
            orderDate: "Дата заказа",
            sellerInformation: "Информация о продавце",
            buyerInformation: "Информация о покупателе",
            sellerDetails: "Детали продавца",
            buyerDetails: "Детали покупателя",
            productDetails: "Детали товара",
            serviceDetails: "Детали услуги",
            description: "Описание",
            price: "Цена",
            platformFee: "Комиссия платформы",
            total: "Итого",
            totalInWords: "Общая сумма словами: :amount евро.",
            paymentInformation: "Информация об оплате",
            bank: "Банк",
            accountHolder: "Владелец счета",
            accountNumber: "Номер счета",
            swiftBic: "SWIFT/BIC",
            currency: "Валюта",
            footerMessage: "SafePocket - продукт DigiXpress OÜ, зарегистрированного в Эстонии",
            partiesInvolved: "Участники",
            client: "Клиент",
            name: "Имя",
            email: "Электронная почта",
            phone: "Телефон",
            location: "Местоположение",
            itemPriceBreakdown: "Детали товара и цены",
            condition: "Состояние",
            paymentInformation: "Информация об оплате",
            bank: "Банк",
            accountHolder: "Владелец счета",
            accountNumber: "Номер счета",
            swiftBic: "SWIFT/BIC",
            currency: "Валюта",
            paymentDescription: "Описание платежа",
            importantNotes: "Важные примечания",
            paymentInstruction: "Инструкция по оплате:",
            paymentInstructionText: "При совершении платежа, пожалуйста, укажите номер счета в описании платежа.",
            inspectionRecommendation: "Рекомендация по осмотру:",
            inspectionRecommendationText: "Настоятельно рекомендуем осмотреть упаковку товара перед подписанием накладной/счета. В случае видимых повреждений упаковки не принимайте товар и позвольте вернуть его продавцу.",
            videoRecordingRequirement: "Требование к видеозаписи:",
            videoRecordingRequirementText: "Пожалуйста, запишите видео при получении и распаковке посылки. Убедитесь, что информация на упаковке четко видна в видео, удерживая кадр на каждой этикетке несколько секунд для читаемости деталей.",
            disputeResolution: "Разрешение споров:",
            disputeResolutionText: "Если возникнут проблемы, вы можете открыть дело о доставке или написать нам на",
            disputeResolutionText2: "с вашими доказательствами. Несоблюдение этих шагов освобождает продавца от ответственности за любой ущерб товарам.",
            invoiceGenerated: "Этот счет был сгенерирован автоматически",
            copyright: "Все права защищены."
        }
    },
    notifications: {
        paymentApproved: {
            title: "Платеж одобрен",
            message: "Ваш счет для транзакции #{referenceCode} был одобрен."
        },
        paymentReceived: {
            title: "Платеж получен",
            message: "Покупатель оплатил транзакцию #{referenceCode}."
        },
        transactionInvoiceRefunded: {
            title: "Счет транзакции возвращен",
            message: "Ваша транзакция #{referenceCode} была возвращена через счет. Пожалуйста, проверьте ваш кошелек."
        },
        newTransactionRequest: {
            title: "Новый запрос транзакции",
            message: "{creatorName} создал транзакцию для {productName}. Пожалуйста, подтвердите в течение {deadlineText}."
        },
        
        // Support messages
        supportTicketReply: {
            title: "Ответ на тикет поддержки",
            message: "Вы получили новый ответ на ваш тикет поддержки: {ticketTitle}"
        },
        
        // Withdrawal messages
        withdrawalApproved: {
            title: "Вывод средств одобрен",
            message: "Ваш запрос на вывод средств на сумму €{amount} одобрен и будет обработан в течение 1-3 рабочих дней."
        },
        withdrawalRejected: {
            title: "Вывод средств отклонен",
            message: "Ваш запрос на вывод средств на сумму €{amount} отклонен. Сумма возвращена на ваш кошелек."
        },
        
        // Invoice messages
        invoicePaymentConfirmed: {
            title: "Платеж подтвержден",
            message: "Ваш платеж по счету на сумму €{amount} подтвержден и зачислен на ваш кошелек."
        },
        invoicePaymentDenied: {
            title: "Платеж отклонен",
            message: "Ваш платеж по счету на сумму €{amount} отклонен. Пожалуйста, обратитесь в службу поддержки, если у вас есть вопросы."
        },
        
        // Verification messages
        verificationApproved: {
            title: "Верификация одобрена",
            message: "Ваша верификация одобрена! Ваш пользовательский уровень повышен до {levelName}."
        },
        verificationRejected: {
            title: "Верификация отклонена",
            message: "Ваша верификация отклонена. Вы можете попробовать снова, посетив страницу верификации.",
            messageWithReason: "Ваша верификация отклонена. Причина: {reason}. Вы можете попробовать снова, посетив страницу верификации."
        },
        addressVerificationApproved: {
            title: "Верификация адреса одобрена",
            message: "Ваша верификация адреса одобрена! Это может разблокировать новые функции и увеличить лимиты транзакций."
        },
        addressVerificationRejected: {
            title: "Верификация адреса отклонена",
            message: "Ваша верификация адреса отклонена. Пожалуйста, просмотрите отзыв и отправьте заново с правильной информацией."
        },
        transactionConfirmed: {
            title: "Транзакция подтверждена",
            messageBuyer: "{confirmerName} подтвердил транзакцию. Пожалуйста, произведите платеж для продолжения.",
            messageSeller: "{confirmerName} подтвердил транзакцию. Транзакция теперь активна."
        },
        invoiceIssued: {
            title: "Счет выдан",
            message: "Счет для транзакции #{referenceCode} был выдан. Пожалуйста, проверьте вашу электронную почту для инструкций по оплате."
        },
        walletPayment: {
            title: "Платеж с кошелька",
            messageProduct: "€{totalAmount} было списано с вашего кошелька за транзакцию #{referenceCode}. Пожалуйста, дождитесь, пока продавец отправит товар.",
            messageService: "€{totalAmount} было списано с вашего кошелька за транзакцию #{referenceCode}. Пожалуйста, дождитесь, пока поставщик услуг начнет предоставление услуги."
        },
        paymentReceivedSeller: {
            title: "Платеж получен",
            messageProduct: "{buyerName} оплатил €{totalPaid} за транзакцию #{referenceCode}. Пожалуйста, отправьте товар.",
            messageService: "{buyerName} оплатил €{totalPaid} за транзакцию услуги #{referenceCode}. Теперь вы можете начать работу над услугой. Платеж будет освобожден после подтверждения клиентом."
        },
        itemShipped: {
            title: "Товар отправлен",
            message: "{sellerName} отправил ваш товар для транзакции #{referenceCode}. Пожалуйста, убедитесь, что тщательно осматриваете упаковку перед принятием от курьера. Если упаковка выглядит поврежденной или показывает признаки удара, не принимайте ее. При получении упаковки мы настоятельно рекомендуем записать видео, которое четко показывает этикетку доставки, состояние упаковки и время доставки. Кроме того, пожалуйста, снимите процесс распаковки. Эта документация будет служить важным доказательством в случае спора. Если видео не предоставлено, SafePocket может не помочь, и риск ляжет на покупателя."
        },
        deliveryConfirmed: {
            title: "Доставка подтверждена",
            message: "{buyerName} подтвердил получение товара для транзакции #{referenceCode}. Пожалуйста, оставьте отзыв."
        },
        leaveReview: {
            title: "Оставить отзыв",
            message: "Ваша транзакция с {otherPartyName} завершена. Пожалуйста, оставьте отзыв, чтобы помочь другим пользователям."
        },
        walletCredited: {
            title: "Кошелек пополнен",
            messageWithShippingAndFee: "€{creditedAmount} было зачислено на ваш кошелек за завершенную транзакцию #{referenceCode} (€{productPrice} товар + €{shippingCost} доставка - €{sellerCommission} комиссия платформы).",
            messageWithShipping: "€{creditedAmount} было зачислено на ваш кошелек за завершенную транзакцию #{referenceCode} (€{productPrice} товар + €{shippingCost} доставка).",
            messageWithFee: "€{creditedAmount} было зачислено на ваш кошелек за завершенную транзакцию #{referenceCode} (€{productPrice} товар - €{sellerCommission} комиссия платформы).",
            message: "€{creditedAmount} было зачислено на ваш кошелек за завершенную транзакцию #{referenceCode}."
        },
        walletCreditAmount: {
            title: "Платеж получен",
            message: "€{formattedAmount} было зачислено на ваш кошелек за транзакцию #{referenceCode} с {buyerName}."
        },
        buyRequest: {
            title: "Запрос на покупку",
            messageProduct: "{creatorName} хочет купить {productTitle} у вас. Пожалуйста, подтвердите в течение {deadlineText}.",
            messageService: "{creatorName} хочет, чтобы вы выполнили {productTitle} для них. Пожалуйста, подтвердите в течение {deadlineText}."
        },
        sellRequest: {
            title: "Запрос на продажу",
            messageProduct: "{creatorName} хочет продать {productTitle} вам. Пожалуйста, подтвердите в течение {deadlineText}.",
            messageService: "{creatorName} хочет предоставить услугу {productTitle} для вас. Пожалуйста, подтвердите в течение {deadlineText}."
        },
        publicTransactionJoin: {
            title: "Кто-то присоединился к вашей транзакции",
            messageSellerJoin: "{joinerName} присоединился к вашей публичной транзакции как продавец. Пожалуйста, произведите платеж для продолжения.",
            messageBuyerJoin: "{joinerName} присоединился к вашей публичной транзакции как покупатель. Транзакция теперь активна.",
            messageDefault: "{joinerName} присоединился к вашей публичной транзакции как {joinerRole}. Транзакция теперь подтверждена и активна."
        },
        successfulTransaction: {
            title: "Успешная транзакция",
            message: "Ваша транзакция была успешно завершена."
        },
        chatMessage: {
            title: "Новое сообщение от {senderName}",
            message: "{message} - {productName}"
        },
        reviewRequest: {
            title: "Запрос на отзыв",
            message: "Ваша транзакция с {otherPartyName} завершена. Пожалуйста, оставьте отзыв, чтобы помочь другим пользователям."
        },
        serviceCompleted: {
            title: "Услуга завершена",
            message: "{serviceProviderName} отметил услугу как завершенную для транзакции #{referenceCode}. Пожалуйста, просмотрите работу и подтвердите, если вы удовлетворены."
        },
        serviceDeliveryConfirmed: {
            title: "Доставка услуги подтверждена",
            message: "{clientName} подтвердил доставку услуги для транзакции #{referenceCode}. Платеж будет освобожден на ваш кошелек."
        },
        newServiceRequest: {
            title: "Новый запрос услуги",
            messageClient: "{creatorName} хочет нанять вас для {serviceTitle}. Пожалуйста, подтвердите в течение {deadlineText}.",
            messageProvider: "{creatorName} хочет предоставить услугу {serviceTitle} для вас. Пожалуйста, подтвердите в течение {deadlineText}."
        },
        servicePaymentProcessed: {
            title: "Платеж за услугу обработан",
            message: "€{totalAmount} было списано с вашего кошелька за транзакцию услуги #{referenceCode}. {serviceProviderName} теперь может начать работу над вашей услугой."
        },
        servicePaymentReceived: {
            title: "Платеж за услугу получен",
            message: "{clientName} оплатил €{totalPaid} за транзакцию услуги #{referenceCode}. Теперь вы можете начать работу над услугой. Платеж будет освобожден после подтверждения клиентом."
        }
    },
    actionButtons: {
        makePayment: "Сделать платеж",
        viewTransaction: "Просмотреть транзакцию",
        leaveReview: "Оставить отзыв",
        viewWallet: "Просмотреть кошелек",
        viewChat: "Просмотреть чат",
        reviewConfirm: "Просмотреть и подтвердить",
        viewDetails: "Просмотреть детали",
        viewService: "Просмотреть услугу",
        viewTicket: "Просмотреть тикет",
        viewProfile: "Просмотреть профиль",
        tryAgain: "Попробовать снова",
        startService: "Начать услугу"
    },
    messages: {
        // Transaction messages
        transactionCreated: "Транзакция создана успешно",
        transactionUpdated: "Транзакция обновлена успешно",
        transactionNotFound: "Транзакция не найдена",
        unauthorizedTransaction: "Неавторизованный доступ к транзакции",
        transactionNotEditable: "Транзакция не находится в редактируемом состоянии",
        transactionNotPayable: "Транзакция не находится в состоянии для оплаты",
        onlyBuyerCanPay: "Только покупатель может произвести оплату за эту транзакцию.",
        onlyBuyerCanCreateInvoice: "Только покупатель может создать счет для этой транзакции.",
        paymentAmountMismatch: "Сумма платежа не соответствует ожидаемой общей сумме.",
        insufficientWalletBalance: "Недостаточно средств в кошельке.",
        paymentProcessed: "Платеж обработан успешно.",
        paymentInitiated: "Платеж инициирован успешно",
        paymentFailed: "Не удалось инициировать платеж. Пожалуйста, попробуйте снова.",
        paymentError: "Произошла ошибка при обработке платежа.",
        maxTransactionsReached: "Вы достигли максимального количества открытых транзакций ({maxTransactions}). У вас сейчас {currentCount} открытых транзакций. Пожалуйста, сначала завершите существующие транзакции.",
        maxTransactionsReachedConfirm: "Вы достигли максимального количества открытых транзакций ({maxTransactions}). Пожалуйста, сначала завершите существующие транзакции.",
        notEligibleForTransactions: "Вы не имеете права создавать транзакции. Пожалуйста, сначала заполните свой профиль и требования верификации.",
        timeToConfirmRequired: "Время подтверждения требуется для частных транзакций.",
        timeToJoinRequired: "Время присоединения требуется для публичных транзакций.",
        deliveryAddressRequired: "Адрес доставки обязателен.",
        paymentDeadlineRequired: "Срок платежа обязателен.",
        transactionAmountExceedsLimit: "Сумма транзакции превышает ваш лимит. Максимально разрешено: €{maxAmount}",
        notAuthorizedToConfirm: "Вы не авторизованы для подтверждения этой транзакции.",
        
        // Chat messages
        cannotSendMessagesToClosed: "Нельзя отправлять сообщения в закрытые транзакции",
        cannotSendFilesToClosed: "Нельзя отправлять файлы в закрытые транзакции",
        cannotChatOnClosed: "Нельзя общаться в закрытых транзакциях",
        
        // Dispute messages
        unauthorizedDisputeAccess: "Вы не авторизованы для открытия спора по этой транзакции.",
        disputeAlreadyExists: "Спор уже существует для этой транзакции.",
        disputeOpenedSuccessfully: "Спор открыт успешно.",
        disputeCancelledSuccessfully: "Спор отменен успешно.",
        noDisputeFound: "Спор не найден для этой транзакции.",
        onlyDisputeOpenerCanCancel: "Только тот, кто открыл спор, может его отменить.",
        onlyOpenDisputesCanBeCancelled: "Только открытые споры могут быть отменены.",
        unauthorizedDisputeChat: "Неавторизованный доступ к чату спора.",
        disputeMessageError: "Произошла ошибка при отправке сообщения.",
        disputeFileError: "Произошла ошибка при отправке файлов.",
        unauthorizedDisputeMessages: "Вы не авторизованы для просмотра сообщений спора по этой транзакции.",
        disputeError: "Произошла ошибка при открытии спора.",
        disputeCancelError: "Произошла ошибка при отмене спора.",
        
        // Support messages
        supportTicketCreated: "Тикет поддержки создан успешно",
        
        // Wallet messages
        depositSuccessful: "Депозит успешен!",
        withdrawalSubmitted: "Запрос на вывод средств подан успешно!",
        pinRequiredForWithdrawal: "PIN-код требуется для вывода средств. Пожалуйста, сначала настройте свой PIN-код.",
        invalidBankAccount: "Выбранный банковский счет недействителен",
        insufficientBalanceForWithdrawal: "Недостаточно средств для вывода",
        invoiceCreatedAndSent: "Счет создан и отправлен успешно",
        invoiceCreatedEmailFailed: "Счет создан успешно, но доставка по электронной почте не удалась",
        invoiceCreationFailed: "Не удалось создать счет. Пожалуйста, попробуйте снова.",
        biometricVerification: "биометрическая верификация",
        addressVerification: "верификация адреса",
        withdrawalRequiresVerificationSingle: "Вывод средств требует продвинутого уровня верификации. Пожалуйста, завершите вашу {requirement} для доступа к выводу средств.",
        withdrawalRequiresVerificationMultiple: "Вывод средств требует продвинутого уровня верификации. Пожалуйста, завершите ваши {requirements} для доступа к выводу средств.",
        withdrawalRequiresUpgrade: "Вывод средств требует продвинутого уровня верификации. Пожалуйста, обновите свой аккаунт для вывода средств.",
        
        // Bank Account messages
        bankAccountAddedSuccessfully: "Банковский счет добавлен успешно",
        bankAccountDeletedSuccessfully: "Банковский счет удален успешно",
        
        // Discount Code messages
        codeNotFoundOrAccessDenied: "Код не найден или доступ запрещен",
        
        // Dispute messages (additional)
        disputesCanOnlyBeOpenedService: "Споры можно открывать только после того, как обе стороны подтвердили услугу и до того, как клиент подтвердит доставку услуги.",
        disputesCanOnlyBeOpenedProduct: "Споры можно открывать только после того, как обе стороны подтвердили транзакцию и до того, как покупатель подтвердит получение.",
        
        // Profile messages
        personalInformationUpdatedSuccessfully: "Личная информация обновлена успешно",
        profileImageUpdatedSuccessfully: "Изображение профиля обновлено успешно",
        addressCreatedSuccessfully: "Адрес создан успешно",
        addressUpdatedSuccessfully: "Адрес обновлен успешно",
        verificationAddressSubmittedSuccessfully: "Адрес для верификации отправлен успешно",
        userTypeSwitchBlocked: "Вы не можете изменить тип пользователя, пока ваш аккаунт верифицирован",
        deviceSessionTerminatedSuccessfully: "Сессия устройства завершена успешно",
        deviceSessionTerminationFailed: "Не удалось завершить сессию устройства. Устройство не найдено или является текущим устройством.",
        deviceSessionsTerminatedSuccessfully: "Завершено {count} сессий устройств успешно",
        accountDeletionRequestSubmittedSuccessfully: "Запрос на удаление аккаунта отправлен успешно. Ваш аккаунт будет удален через 14 дней, если вы не отмените запрос.",
        accountDeletionRequestCancelledSuccessfully: "Запрос на удаление аккаунта отменен успешно.",
        noDeletionRequestFound: "Запрос на удаление не найден.",
        openTransactionsMustBeCompleted: "У вас есть открытые транзакции, которые должны быть завершены перед удалением аккаунта.",
        withdrawAllFundsBeforeDeletion: "Вы должны вывести все средства из своего кошелька перед удалением аккаунта.",
        verificationCodeSentToEmail: "Код верификации отправлен на вашу электронную почту.",
        verificationCodeExpired: "Код верификации истек. Пожалуйста, запросите новый код.",
        invalidVerificationCode: "Неверный код верификации. Пожалуйста, попробуйте снова.",
        failedToSendVerificationEmail: "Не удалось отправить письмо с кодом верификации. Пожалуйста, попробуйте снова.",
        
        // Security messages
        passwordUpdatedSuccessfully: "Пароль обновлен успешно",
        passwordCreatedSuccessfully: "Пароль создан успешно",
        verificationCodeSentSuccessfully: "Код верификации отправлен успешно",
        verificationCodeExpiredOrInvalid: "Код верификации истек или неверен. Пожалуйста, запросите новый код.",
        invalidVerificationCodeTryAgain: "Неверный код верификации. Пожалуйста, попробуйте снова.",
        twoStepVerificationEnabledSuccessfully: "Двухэтапная верификация включена успешно",
        pinSetSuccessfully: "PIN-код установлен успешно",
        pinValidatedSuccessfully: "PIN-код подтвержден успешно",
        invalidPin: "Неверный PIN-код",
        supportTicketCreatedSuccessfully: "Тикет поддержки создан успешно",
        failedToSendVerificationCode: "Не удалось отправить код верификации. Пожалуйста, попробуйте снова.",
        
        // Terms messages
        termsAcceptedSuccessfully: "Условия и положения приняты успешно.",
        mustScrollToBottom: "Вы должны прокрутить до конца условий и положений, чтобы принять их.",
        
        // User Verification messages
        phoneNumberUpdatedSuccessfully: "Номер телефона обновлен успешно",
        addressUpdatedSuccessfully: "Адрес обновлен успешно",
        passportVerificationSubmittedSuccessfully: "Верификация паспорта отправлена успешно",
        nationalIdVerificationSubmittedSuccessfully: "Верификация национального удостоверения личности отправлена успешно",
        driverLicenseVerificationSubmittedSuccessfully: "Верификация водительских прав отправлена успешно",
        phoneVerificationCodeSentSuccessfully: "Код верификации телефона отправлен успешно",
        phoneVerificationCodeVerifiedSuccessfully: "Код верификации телефона подтвержден успешно",
        phoneVerificationCodeExpired: "Код верификации телефона истек. Пожалуйста, запросите новый код.",
        invalidPhoneVerificationCode: "Неверный код верификации телефона. Пожалуйста, попробуйте снова.",
        phoneAlreadyVerified: "Номер телефона уже верифицирован",
        phoneVerificationFailed: "Верификация телефона не удалась. Пожалуйста, попробуйте снова.",
        companyPhoneVerificationCodeSentSuccessfully: "Код верификации корпоративного телефона отправлен успешно",
        companyPhoneVerificationCodeVerifiedSuccessfully: "Код верификации корпоративного телефона подтвержден успешно",
        companyPhoneVerificationCodeExpired: "Код верификации корпоративного телефона истек. Пожалуйста, запросите новый код.",
        invalidCompanyPhoneVerificationCode: "Неверный код верификации корпоративного телефона. Пожалуйста, попробуйте снова.",
        companyPhoneAlreadyVerified: "Корпоративный номер телефона уже верифицирован",
        companyPhoneVerificationFailed: "Верификация корпоративного телефона не удалась. Пожалуйста, попробуйте снова.",
        
        // Transaction messages (additional)
        maxTransactionsReached: "Вы достигли максимального количества открытых транзакций ({maxTransactions}). Пожалуйста, завершите существующие транзакции сначала.",
        notEligibleToJoinTransactions: "Вы не имеете права участвовать в транзакциях. Пожалуйста, завершите требования верификации сначала.",
        unableToVerifyEligibility: "Не удалось проверить ваше право. Пожалуйста, попробуйте снова или обратитесь в поддержку.",
        transactionAmountExceedsLimit: "Сумма транзакции превышает ваш лимит. Максимально разрешено: €{maxAmount}",
        unableToVerifyAmountLimits: "Не удалось проверить лимиты суммы транзакции. Пожалуйста, попробуйте снова или обратитесь в поддержку.",
        transactionNotConfirmable: "Транзакция не находится в состоянии, подлежащем подтверждению.",
        alreadyConfirmedTransaction: "Вы уже подтвердили эту транзакцию.",
        confirmationDeadlinePassed: "Срок подтверждения истек. Транзакция была отменена.",
        errorCheckingDeadline: "Ошибка при проверке срока транзакции. Пожалуйста, попробуйте снова.",
        transactionConfirmedSuccessfully: "Транзакция успешно подтверждена.",
        errorConfirmingTransaction: "Произошла ошибка при подтверждении транзакции. Пожалуйста, попробуйте снова.",
        onlyCreatorCanClose: "Только создатель транзакции может закрыть её.",
        transactionCannotBeClosed: "Транзакцию нельзя закрыть на этом этапе. Только транзакции, которые находятся в ожидании или ожидают подтверждения, могут быть закрыты.",
        transactionClosedSuccessfully: "Транзакция успешно закрыта.",
        errorClosingTransaction: "Произошла ошибка при закрытии транзакции.",
        notAuthorizedToReport: "У вас нет права сообщать об этой транзакции.",
        
        // Translation API messages
        translationUpdatedSuccessfully: "Перевод успешно обновлен",
        cacheClearedSuccessfully: "Кэш успешно очищен",
        
        // Transaction messages (additional)
        notAuthorizedToConfirm: "У вас нет права подтверждать эту транзакцию.",
        transactionRefusedSuccessfully: "Транзакция успешно отклонена.",
        errorRefusingTransaction: "Произошла ошибка при отклонении транзакции.",
        notAuthorizedToRefuse: "У вас нет права отклонять эту транзакцию.",
        transactionNotRefusable: "Транзакция не находится в состоянии, подлежащем отклонению.",
        cannotRefuseOwnTransaction: "Вы не можете отклонять транзакцию, которую создали.",
        transactionCancelledSuccessfully: "Транзакция успешно отменена.",
        errorCancellingTransaction: "Произошла ошибка при отмене транзакции.",
        transactionNotCancellable: "Транзакцию нельзя отменить на этом этапе. Только транзакции, ожидающие оплаты, могут быть отменены.",
        transactionReportedSuccessfully: "Транзакция успешно сообщена. Наша команда поддержки рассмотрит проблему.",
        
        // Transaction creation messages
        notEligibleToCreateTransactions: "Вы не имеете права создавать транзакции. Пожалуйста, завершите требования профиля и верификации сначала.",
        timeToConfirmRequired: "Время подтверждения требуется для частных транзакций.",
        timeToJoinRequired: "Время присоединения требуется для публичных транзакций.",
        deliveryAddressRequired: "Адрес доставки обязателен.",
        paymentDeadlineRequired: "Срок оплаты обязателен.",
        onlyBuyerCanCancel: "Только покупатель может отменить транзакцию во время оплаты.",
        
        // Transaction state messages
        transactionCannotBeReported: "Транзакцию нельзя сообщить в её текущем состоянии.",
        errorReportingTransaction: "Произошла ошибка при сообщении о транзакции.",
        
        // Transaction edit messages
        unauthorizedAccessToTransaction: "Неавторизованный доступ к транзакции",
        transactionNotEditable: "Транзакция не находится в состоянии, подлежащем редактированию",
        transactionUpdatedSuccessfully: "Транзакция успешно обновлена",
        
        // Payment messages
        onlyBuyerCanMakePayment: "Только покупатель может произвести оплату за эту транзакцию.",
        transactionNotPayable: "Транзакция не находится в состоянии, подлежащем оплате.",
        paymentAmountMismatch: "Сумма платежа не соответствует ожидаемой общей сумме.",
        insufficientWalletBalance: "Недостаточный баланс кошелька.",
        paymentProcessedSuccessfully: "Платеж успешно обработан.",
        paymentInitiatedSuccessfully: "Платеж успешно инициирован",
        failedToInitiatePayment: "Не удалось инициировать платеж. Пожалуйста, попробуйте снова.",
        errorProcessingPayment: "Произошла ошибка при обработке платежа.",
        onlyBuyerCanCreateInvoice: "Только покупатель может создать счет на оплату для этой транзакции.",
        failedToCreateInvoice: "Не удалось создать счет. Пожалуйста, попробуйте снова.",
        
        // Service messages
        onlyServiceProviderCanMarkCompleted: "Только поставщик услуг может отметить услугу как завершенную.",
        actionOnlyForServiceTransactions: "Это действие доступно только для транзакций услуг.",
        serviceCanOnlyBeMarkedCompletedWhenInProgress: "Услугу можно отметить как завершенную только когда она выполняется.",
        serviceMarkedAsCompletedSuccessfully: "Услуга успешно отмечена как завершенная.",
        errorMarkingServiceAsCompleted: "Произошла ошибка при отметке услуги как завершенной.",
        onlyClientCanConfirmDelivery: "Только клиент может подтвердить доставку услуги.",
        serviceDeliveryCanOnlyBeConfirmedWhenCompleted: "Доставку услуги можно подтвердить только когда услуга завершена.",
        serviceDeliveryConfirmedSuccessfully: "Доставка услуги успешно подтверждена.",
        errorConfirmingServiceDelivery: "Произошла ошибка при подтверждении доставки услуги.",
        
        // Transaction limit messages
        transactionLimitReached: "Вы достигли максимального количества открытых транзакций ({maxTransactions}). У вас сейчас {currentCount} открытых транзакций. Пожалуйста, завершите существующие транзакции сначала.",
        
        // Transaction update error messages
        errorUpdatingTransaction: "Произошла ошибка при обновлении транзакции",
        invalidTimeFormat: "Неверный формат времени. Пожалуйста, используйте форматы типа \"2h\", \"24h\", \"3d\" и т.д.",
        requiredFieldMissing: "Отсутствует обязательное поле. Пожалуйста, заполните все обязательные поля.",
        shippingProviderRequired: "Пожалуйста, выберите поставщика доставки.",
        
        // Invoice messages
        invoiceCreatedAndSentSuccessfully: "Счет создан и отправлен успешно",
        invoiceCreatedButEmailFailed: "Счет создан успешно, но доставка электронной почты не удалась",
        
        // General messages
        validationFailed: "Валидация не удалась",
        errorOccurred: "Произошла ошибка. Пожалуйста, попробуйте снова.",
        success: "Успех",
        error: "Ошибка",
        unauthorized: "Неавторизован",
        forbidden: "Запрещено",
        notFound: "Не найдено",
        serverError: "Внутренняя ошибка сервера"
    },

    // Transaction History Translations
    transactionHistory: {
        created: "Транзакция была создана",
        buyerConfirmed: "Покупатель подтвердил транзакцию",
        sellerConfirmed: "Продавец подтвердил транзакцию",
        paymentCompleted: "Платеж был успешно завершен",
        shippingStarted: "Продавец начал отправку товара",
        shippingCompleted: "Товар был успешно отправлен",
        deliveryConfirmed: "Покупатель подтвердил получение товара",
        disputeOpened: "Спор был открыт",
        disputeResolved: "Спор был разрешен",
        cancelled: "Транзакция была отменена",
        expired: "Транзакция истекла из-за бездействия",
        refunded: "Транзакция была возвращена",
        statusChanged: "Статус изменен с {{oldStatus}} на {{newStatus}}",
        edited: "Детали транзакции были обновлены",
        closed: "Транзакция была закрыта создателем",
        reported: "Транзакция была сообщена в службу поддержки",
        refused: "Транзакция была отклонена пользователем",
        serviceCompleted: "Поставщик услуг отметил услугу как завершенную",
        serviceDeliveryConfirmed: "Клиент подтвердил получение услуги и одобрил освобождение платежа"
    },

    // Transaction Status Translations
    transactionStatus: {
        0: "В ожидании",
        1: "Ожидает подтверждения",
        2: "Принято",
        3: "Отклонено",
        4: "Отменено",
        5: "Завершено",
        6: "Отправлено",
        7: "Доставлено",
        8: "Истекло",
        9: "Спор",
        10: "Возвращено",
        11: "Отменено продавцом",
        12: "Отменено покупателем",
        13: "Отменено администратором",
        14: "Отменено системой"
    },

    // Dispute System Messages
    dispute: {
        adminJoined: "Агент SafePocket присоединился к чату для помощи в разрешении спора.",
        disputeOpened: "Спор открыт",
        disputeCancelled: "Спор отменен",
        adminJoinedTitle: "Администратор присоединился",
        systemMessage: "Системное сообщение"
    }
};
