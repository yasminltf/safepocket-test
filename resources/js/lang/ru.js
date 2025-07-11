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
        profileImageUpdateSuccess: 'Изображение профиля успешно обновлено',
        genericError: 'Произошла ошибка. Пожалуйста, попробуйте еще раз.',
        sessionTerminated: 'Сессия успешно завершена',
        passwordChanged: 'Пароль успешно изменен',
        pinChanged: 'PIN-код успешно изменен'
    },
    settings: {
        darkMode: 'Темный режим',
        language: 'Язык',
        security: 'Безопасность',
        devices: 'Устройства',
        languageDescription: 'Пожалуйста, выберите ваш язык.',
        thisDevice: 'Это Устройство',
        otherDevices: 'Другие Устройства',
        terminateSession: 'Завершить Сессию',
        terminateSessionDescription: 'Вы уверены, что хотите завершить эту сессию?',
        terminateSessionConfirm: 'Да, Завершить Сессию',
        deviceDetails: 'Устройство Детали',
        password: 'Пароль',
        changePassword: 'Изменить Пароль',
        createPassword: 'Создать Пароль',
        oldPassword: 'Старый Пароль',
        newPassword: 'Новый Пароль',
        confirmNewPassword: 'Подтвердите Новый Пароль',
        enterOldPassword: 'Введите ваш старый пароль',
        enterNewPassword: 'Введите ваш новый пароль',
        reEnterNewPassword: 'Повторно введите ваш новый пароль',
        noPasswordDescription: 'Вы вошли через {provider}. Создайте пароль для защиты вашего аккаунта.',
        passwordCreatedSuccess: 'Пароль успешно создан',
        passwordUpdatedSuccess: 'Пароль успешно обновлен',
        twoFactor: '2-х Этапная Верификация',
        enterCode: 'Введите Код',
        enterVerificationCode: 'Введите код подтверждения',
        pinCode: 'ПИН-код',
        pinCodeDescription: 'Вы Должны Зарегистрировать Желаемый ПИН-код. Мы Запрашиваем ПИН-код1 Для Подтверждения Транзакций И Входа В Приложение. Мы Используем ПИН-код2 Для Сброса ПИН-кода1 В Случае Его Забывания.',
        createPin: 'Создайте Ваш ПИН',
        confirmPin: 'Подтвердите Ваш ПИН',
        forgotPin: 'Забыли ПИН',
        forgotPincode: 'Забыли ПИН-код',
        forgotPinDescription: 'Если Вы Забыли Свой ПИН-код И Хотите Получить Новый ПИН-код, Пожалуйста, Обратитесь В Службу Поддержки.',
        twoFactorDescription: 'Для активации двухэтапной верификации, ссылка будет отправлена на адрес электронной почты',
        twoFactorDescription2: 'и вы должны нажать на ссылку, чтобы активировать двухэтапную верификацию.'
    },
    profile: {
        title: 'Профиль',
        personalinformation: 'Личная информация',
        level: 'Уровень',
        verification: 'Верификация',
        address: 'Адрес',
        bank: 'Банк',
        support: 'Поддержка',
        userId: 'ID пользователя',
        completedTransactions: 'Завершенные транзакции',
        totalTransactions: 'Всего транзакций',
        review: 'Обзор',
        notVerified: 'Не подтверждено',
        notSet: 'Не установлено',
        personalInformation: 'Личная информация',
        starter: 'Начальный',
        intermediate: 'Средний',
        advanced: 'Продвинутый',
        trustedMerchant: 'Доверенный продавец',
        email: 'Эл. почта',
        fullName: 'Полное имя',
        phoneNumber: 'Номер телефона',
        dateOfBirth: 'Дата рождения',
        gender: 'Пол',
        profileImage: 'Фото профиля',
        nameModal: {
            firstName: 'Имя',
            middleName: 'Отчество',
            lastName: 'Фамилия',
            nameDescription: 'Пожалуйста, введите ваше полное имя. Эта информация будет использоваться для идентификации вас в системе.'
        },
        phoneModal: {
            title: 'Верификация Телефона',
            phoneDescription: 'Пожалуйста, введите ваш номер телефона. Мы отправим код подтверждения на этот номер.',
            phoneNumber: 'Номер Телефона',
            sendCode: 'Отправить Код',
            invalidEstonianNumber: 'Пожалуйста, введите действительный эстонский мобильный номер, начинающийся с 5',
            invalidNumberDev: 'Пожалуйста, введите не менее 5 цифр',
            verificationInfo: 'В настоящее время поддерживаются только эстонские мобильные номера. Код подтверждения будет отправлен по SMS.',
            verificationInfoDev: 'Активен тестовый режим. Реальное SMS не будет отправлено, но код будет записан в журналы сервера.'
        },
        otpModal: {
            title: 'Подтвердить Код',
            enterVerificationCode: 'Введите код подтверждения, отправленный на',
            verify: 'Подтвердить',
            resend: 'Отправить Код Повторно',
            codeValidTime: 'Код подтверждения действителен в течение 10 минут'
        },
        invalidPhoneData: 'Неверные данные телефона. Пожалуйста, попробуйте снова.',
        sendCodeFailed: 'Не удалось отправить код подтверждения. Пожалуйста, попробуйте снова.',
        verificationFailed: 'Проверка не удалась. Пожалуйста, проверьте код и попробуйте снова.',
        networkError: 'Ошибка сети. Пожалуйста, проверьте подключение к интернету и попробуйте снова.',
        invalidVerificationCode: 'Неверный код подтверждения. Пожалуйста, попробуйте снова.',
        dateOfBirthModal: {
            title: 'Дата рождения',
            day: 'День',
            month: 'Месяц',
            year: 'Год',
            save: 'Сохранить',
            ageError: 'Вам должно быть не менее 18 лет, чтобы использовать этот сервис',
            ageRequirement: 'Вам должно быть не менее 18 лет'
        },
        genderModal: {
            title: 'Пол',
            male: 'Мужской',
            female: 'Женский',
            other: 'Другой'
        },
        profileImageModal: {
            title: 'Фото профиля',
            description: 'Загрузите фото профиля, чтобы персонализировать свой аккаунт. Это изображение будет видно другим пользователям.',
            dragAndDrop: 'Перетащите изображение сюда или',
            browseFiles: 'Выберите файл',
            maxSize: 'Максимальный размер файла: 5МБ',
            uploadButton: 'Загрузить изображение',
            invalidImageType: 'Неверный тип файла. Пожалуйста, загрузите изображение.',
            imageTooLarge: 'Изображение слишком большое. Максимальный размер - 5МБ.',
            changeImage: 'Изменить изображение',
            addImage: 'Добавить изображение'
        },
        delivery: {
            title: 'Адрес доставки',
            title2: 'Заголовок',
            description: 'Пожалуйста, добавьте ваш адрес доставки.',
            recipientName: 'Полное имя получателя',
            recipientPhone: 'Мобильный телефон получателя'
        },
    },
    address: {
        title: 'Адрес',
        addNew: 'Добавить Новый Адрес',
        recipientName: 'Полное Имя Получателя',
        recipientPhone: 'Номер Телефона Получателя',
        country: 'Страна',
        state: 'Область',
        city: 'Город',
        zipCode: 'Почтовый Индекс',
        streetLine: 'Улица',
        waiting: 'Ожидание',
        verified: 'Подтверждено',
        office: 'Офис',
        home: 'Дом'
    },
    devices: {
        title: 'Устройства',
        thisDevice: 'Это Устройство',
        otherDevices: 'Другие Устройства:',
        androidVersion: 'Версия Android',
        location: 'Местоположение',
        lastActive: 'Последняя Активность',
        terminateSession: 'Завершить Сессию',
        terminating: 'Завершаю...'
    },
    signOut: {
        title: 'Запомнить Данные Для Входа?',
        description: 'В Следующий Раз Вы Сможете Войти Без Имени Пользователя И Пароля.',
        rememberAndSignOut: 'Запомнить И Выйти',
        signOut: 'Выйти'
    },
    language: {
        title: 'Язык',
        selectPrompt: 'Пожалуйста, Выберите Ваш Язык.',
        english: 'Английский',
        estonian: 'Эстонский',
        russian: 'Русский'
    },
    common: {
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
        or: 'Или',
        acceptAndActivate: 'Принять и Активировать',
        unableToAccessCamera: 'Невозможно получить доступ к камере. Пожалуйста, убедитесь, что разрешения камеры предоставлены.',
        acceptAndContinue: 'Принять и Продолжить',
        recording: 'Запись',
        stopRecording: 'Остановить Запись',
        record: 'Записать',
        yourBrowserDoesNotSupportTheVideoTag: 'Ваш браузер не поддерживает видео тег.',
        acceptAndUpload: 'Принять и Загрузить',
        upload: 'Загрузить',
        addNewAddress: 'Добавить Новый Адрес',
        more: 'Больше',
        address: 'Адрес',
        ticket: 'Билет',
        home: 'Главная',
        wallet: 'Кошелек',
        transaction: 'Транзакция',
        chat: 'Чат',
        profile: 'Профиль',
        userAgreement: 'Пользовательское Соглашение',
        privacyPolicy: 'Политика Конфиденциальности',
        collapse: 'Свернуть',
        cameraInUse: 'Камера в настоящее время используется другим приложением. Пожалуйста, закройте другие приложения, которые могут использовать камеру.',
        delete: 'Удалить',
        confirm: 'Подтвердить',
        back: 'Назад',
        confirmed: 'Подтверждено',
        ok: 'ОК'
    },
    auth: {
        login: 'Вход',
        signup: 'Регистрация',
        loginWithFacebook: 'Войти через Facebook',
        loginWithGoogle: 'Войти через Google',
        signupWithFacebook: 'Зарегистрироваться через Facebook',
        signupWithGoogle: 'Зарегистрироваться через Google',
        welcomeBack: 'Привет, с возвращением! 👋',
        enterEmail: 'Введите вашу почту',
        enterPassword: 'Введите ваш пароль',
        enterFullName: 'Введите ваше полное имя',
        rememberMe: 'Запомнить меня',
        forgotPassword: 'Забыли пароль?',
        acceptTerms: 'Я принимаю условия использования и политику конфиденциальности',
        verificationLinkSent: 'Ссылка для подтверждения отправлена',
        verificationEmailSent: 'Мы отправили ссылку для подтверждения на',
        checkEmailAndClick: 'Пожалуйста, проверьте вашу почту и нажмите на ссылку, чтобы завершить регистрацию.',
        didntReceiveEmail: 'Не получили письмо? Попробуйте снова'
    },
    verification: {
        passport: 'Паспорт',
        nationalId: 'Удостоверение Личности',
        drivingLicense: 'Водительские Права',
        selfie: 'Селфи',
        front: 'Передняя Сторона',
        back: 'Задняя Сторона',
        pending: 'В Ожидании',
        verified: 'Подтверждено',
        incomplete: 'Не Завершено',
        document: 'Документ',
        countriesSupported: 'стран поддерживается'
    },
    wallet: {
        deposit: {
            title: 'Пополнение',
            amount: 'Сумма Пополнения',
            amountDescription: 'Пожалуйста, Введите Сумму Пополнения',
            paymentMethod: 'Способ Оплаты',
            fee: 'Комиссия',
            onlineBanking: 'Онлайн Банкинг',
            card: 'Visa/Mastercard',
            invoice: 'Оплата По Счету',
            next: 'Далее',
            pay: 'Оплатить',
            totalPay: 'Итого к Оплате'
        },
        withdraw: {
            title: 'Вывод',
            preWithdrawTitle: 'Предварительный отчет о выводе',
            amount: 'Сумма',
            amountDescription: 'Введите сумму для вывода',
            requestedAmount: 'Запрошенная сумма',
            bankName: 'Название банка',
            iban: 'IBAN',
            fullName: 'Полное имя',
            fee: 'Комиссия',
            theAmountYouReceive: 'Сумма к получению',
            withdrawButton: 'Вывести',
            enterPin: 'Введите PIN-код',
            bankAccount: 'Банковский счет',
            bankAccountDescription: 'Выберите банковский счет',
            addBank: 'Добавить банковский счет',
            confirmToReceive: 'Подтвердить получение',
            yourBalance: 'Ваш баланс',
            loadingBankAccounts: 'Загрузка банковских счетов...',
            noBankAccounts: 'Банковские счета не найдены. Пожалуйста, сначала добавьте один.',
            successTitle: 'Успешный Запрос На Вывод',
            successDescription: 'Вы Получите В Течение 1-3 Рабочих Дней.'
        },
        transactions: 'Транзакции',
        amount: 'Сумма',
        index: {
            title: 'Кошелек',
            availableBalance: 'Доступный Баланс',
            allTransactions: 'Все Транзакции',
            pendingTransactions: 'Ожидающие Транзакции',
            completedTransactions: 'История Завершенных Транзакций',
            pending: 'В Ожидании',
            filters: 'Фильтры',
            deposit: 'Пополнение',
            withdraw: 'Вывод',
            noTransactions: 'У вас пока нет транзакций',
            noPendingTransactions: 'У вас пока нет ожидающих транзакций',
            noCompletedTransactions: 'У вас пока нет завершенных транзакций'
        }
    },
    navigation: {
        home: 'Главная',
        wallet: 'Кошелек',
        transaction: 'Транзакция',
        chat: 'Чат',
        profile: 'Профиль'
    },
    dashboard: {
        title: 'Главная',
        transactions: {
            title: 'Транзакции',
            noTransactions: 'У вас пока нет транзакций',
            seeDetails: 'Подробнее',
            successful: 'Успешные',
            pending: 'В Ожидании',
            canceled: 'Отмененные',
            createNew: 'Создать Новую Транзакцию'
        },
        wallet: {
            title: 'Мой Кошелек',
            balance: 'Баланс'
        },
        history: {
            title: 'История Транзакций',
            seeDetails: 'Подробнее',
            requestTo: 'Запрос',
            transactionId: 'ID',
            product: 'Продукт',
            category: 'Категория',
            stepDetails: 'Детали этапа будут здесь...',
            buy: 'Покупка',
            sell: 'Продажа',
            status: {
                successful: 'Успешно',
                pending: 'В Ожидании',
                canceled: 'Отменено'
            },
            steps: {
                confirmation: 'Подтверждение',
                buyerPayment: 'Оплата Покупателем',
                sellerSend: 'Отправка Продавцом',
                buyerReceived: 'Получение Покупателем'
            }
        }
    },
    chat: {
        title: 'Чат',
        searchPlaceholder: 'Поиск чатов...',
        filter: 'Фильтр',
        noChats: 'Нет доступных чатов',
        noChatsDescription: 'Начните транзакцию, чтобы начать общение с другими пользователями',
        messagePlaceholder: 'Введите ваше сообщение...',
        buyer: 'Покупатель',
        seller: 'Продавец',
        status: {
            completed: 'Завершено',
            canceled: 'Отменено',
            pending: 'В ожидании',
            successful: 'Успешно',
            delivered: 'Доставлено',
            expired: 'Истекло',
            pending_join: 'Ожидает присоединения',
            waiting_confirmation: 'Ожидает подтверждения',
            waiting_payment: 'Ожидает оплаты',
            payment_confirmed: 'Оплата подтверждена',
            waiting_shipping: 'Ожидает отправки',
            shipped: 'Отправлено',
            refunded: 'Возвращено',
            dispute: 'Спор'
        },
        steps: {
            confirmation: 'Подтверждение',
            buyerPayment: 'Оплата Покупателем',
            sellerSend: 'Отправка Продавцом',
            buyerReceive: 'Получение Покупателем',
            completed: 'Завершено',
            confirmed: 'Подтверждено',
            waitingConfirmation: 'Ожидание Подтверждения',
            waitingForYourPayment: 'Ожидание Вашего Платежа',
            buyerAndSellerMustConfirmTransactionBy: 'Покупатель и продавец должны подтвердить транзакцию до',
            buyerMustPayBy: 'Покупатель должен оплатить транзакцию до',
            buyerMustPay: 'Покупатель Должен Оплатить',
            by: 'До',
            pay: 'Оплатить',
            sellerMustSendBy: 'Продавец должен отправить товар до',
            markAsSent: 'Отметить как Отправлено',
            confirmDeliveryReceived: 'Пожалуйста, подтвердите, что вы безопасно получили товар.',
            lastChanceToPost: 'Последний шанс отправить:',
            recipientAddress: 'Адрес получателя',
            iSent: 'Я отправил',
            noDeliveryAddress: 'Адрес доставки недоступен',
            shippingCompany: 'Транспортная компания',
            shippingCost: 'Стоимость доставки',
            shippingPaidBy: 'Доставку оплачивает',
            shippingPhone: 'Телефон доставки',
            shippingWebsite: 'Сайт доставки'
        },
        popups: {
            confirmation: {
                title: 'Вы принимаете сделку?',
                message: 'У вас есть время до {time} для подтверждения сделки. В противном случае сделка будет автоматически отменена после указанного времени.',
                confirm: 'Принять',
                refuse: 'Отказаться'
            },
            address: {
                title: 'Выберите адрес доставки',
                message: 'Пожалуйста, выберите адрес, куда вы хотите получить товар.',
                confirm: 'Подтвердить',
                refuse: 'Отмена',
                addNew: 'Добавить новый адрес'
            },
            payment: {
                title: 'Подтверждение оплаты',
                message: 'У вас есть время до {time} для оплаты ${price}. В противном случае сделка будет автоматически отменена после указанного времени.',
                pay: 'Оплатить',
                refuse: 'Отмена'
            },
            shipping: {
                title: 'Информация о доставке',
                message: 'Пожалуйста, подождите пока {sellerName} отправит товар. У продавца есть время до {time} для отправки посылки.',
                close: 'Закрыть'
            },
            shippingReceipt: {
                title: 'Квитанция об отправке',
                trackingCode: 'Код отслеживания',
                viewReceipt: 'Посмотреть квитанцию',
                description: 'Товар был доставлен в почтовое отделение, как показано на изображении ниже.'
            },
            deliveryConfirmation: {
                title: 'Подтверждение доставки',
                message: 'Вы получили товар в сохранности?',
                confirm: 'Да, я получил',
                reportProblem: 'Сообщить о проблеме',
                uploadFile: 'Загрузить файл'
            }
        },
        tooltips: {
            report: 'Сообщить о проблеме',
            chatWith: 'Чат с ',
            edit: 'Редактировать транзакцию',
            close: 'Закрыть транзакцию'
        },
    },
    transaction: {
        title: 'Транзакции',
        newTransaction: 'Новая транзакция',
        requestTo: 'Запрос к',
        details: 'Детали транзакции',
        id: 'ID транзакции',
        recent_transactions: 'Люди, с которыми вы в последнее время совершили транзакцию.',
        deliveryAddressPopup: {
            newAddress: 'Новый адрес',
            savedAddress: 'Сохраненный адрес'
        },
        addBuyerModal: {
            title: 'Добавить Покупателя',
            subtitle: 'Пожалуйста, укажите пользователя, которого вы хотите добавить.'
        },
        tabs: {
            product: 'Продукт',
            parties: 'Участники',
            delivery: 'Доставка'
        },
        status: {
            title: 'Последний статус транзакции',
            latestTransactionStatus: 'Последний статус транзакции',
            waitingPayment: 'Оплата покупателя',
            paymentConfirmed: 'Оплата подтверждена',
            waitingShipping: 'Продавец отправляет',
            successful: 'Успешно',
            canceled: 'Отменено',
            pendingJoin: 'Подтверждение',
            pending_join: 'Подтверждение',
            shipped: 'Отправлено',
            delivered: 'Доставлено',
            expired: 'Истекло',
            dispute: 'Спор',
            refunded: 'Возвращено',
            waiting_confirmation: 'Ожидает подтверждения'
        },
        productInfo: 'Информация о продукте',
        productName: 'Название продукта',
        category: 'Категория',
        productLink: 'Ссылка на продукт',
        description: 'Описание',
        parties: 'Участники',
        role: {
            buyer: 'Покупатель',
            seller: 'Продавец'
        },
        waitingForYou: 'Ожидание вас',
        joinToComplete: 'Присоединитесь для завершения транзакции',
        deliveryInfo: 'Информация о доставке',
        deliveryAddress: 'Адрес доставки',
        shippingProvider: 'Служба доставки',
        shippingPayer: 'Плательщик доставки',
        buyerPays: 'Покупатель оплачивает доставку',
        sellerPays: 'Продавец оплачивает доставку',
        timeToPost: 'Время на отправку',
        timeToConfirm: 'Время на подтверждение',
        paymentInfo: 'Информация об оплате',
        productPrice: 'Цена продукта',
        shippingCost: 'Стоимость доставки',
        platformFee: 'Комиссия платформы',
        total: 'Итого',
        createdAt: 'Создано',
        joinTransaction: 'Присоединиться к транзакции',
        joinConfirmation: 'Подтверждение присоединения к транзакции',
        joinConfirmationText: 'Присоединяясь к этой транзакции, вы соглашаетесь с условиями. После присоединения вы сможете общаться с другой стороной и продолжить транзакцию.',
        confirm: 'Подтвердить',
        cancel: 'Отмена',
        filter: 'Фильтр',
        search: 'Поиск транзакций...',
        tabs: {
            product: 'Товар',
            parties: 'Стороны',
            delivery: 'Доставка'
        },
        create: {
            title: 'Создание Новой Транзакции',
            product: {
                title: 'Название',
                titleDescription: 'Пожалуйста, Укажите Название Продукта.',
                category: 'Категория',
                categoryDescription: 'Пожалуйста, Укажите Тип Категории Продукта.',
                condition: 'Тип',
                new: 'Новый',
                used: 'Б/У',
                link: 'Ссылка на Продукт',
                linkDescription: 'Пожалуйста, Укажите Ссылку на Продукт.',
                price: 'Цена',
                priceDescription: 'Пожалуйста, Укажите Цену Продукта.'
            },
            parties: {
                myRole: 'Моя Роль',
                buyer: 'Покупатель',
                seller: 'Продавец',
                addBuyer: 'Добавить Покупателя',
                addSeller: 'Добавить Продавца',
                selectParty: 'Пожалуйста, выберите {role} для транзакции',
                publicAccess: 'Транзакция с Публичным Доступом',
                forPublicJoining: 'Для Публичного Присоединения'
            },
            delivery: {
                deliveryAddress: 'Адрес доставки',
                deliveryAddressDescription: 'Пожалуйста, укажите адрес доставки.',
                shipping: 'Доставка/Почта',
                shippingDescription: 'Пожалуйста, укажите поставщика доставки.',
                timeToConfirm: 'Время для подтверждения',
                timeToConfirmDescription: 'Пожалуйста, укажите время для подтверждения.',
                paymentDeadline: 'Срок оплаты',
                paymentDeadlineDescription: 'Пожалуйста, укажите время, которое есть у покупателя для оплаты.',
                description: 'Описание и файл',
                descriptionDescription: 'Пожалуйста, добавьте описание и файлы.'
            },
            next: 'Далее',
            previous: 'Назад',
            create: 'Создать',
            success: {
                title: 'Транзакция Успешно Создана',
                description: 'Ваша транзакция успешно создана. У {buyerName} есть {timeToConfirm} для подтверждения приглашения.',
                viewTransaction: 'Просмотреть Транзакцию',
                backToHome: 'Вернуться на Главную'
            },
            error: 'Произошла ошибка при создании транзакции'
        },
        edit: {
            title: 'Редактировать Транзакцию',
            changeBuyer: 'Изменить Покупателя',
            changeSeller: 'Изменить Продавца',
            save: 'Сохранить Изменения',
            saving: 'Сохранение...',
            error: 'Ошибка сохранения транзакции',
            notEditable: 'Эта транзакция не может быть отредактирована, так как она прошла начальные этапы.',
            success: {
                title: 'Транзакция Сохранена',
                message: 'Ваша Транзакция Была Успешно Отредактирована. Отредактированная Транзакция Должна Быть Одобрена Продавцом.',
                transactionDetail: 'Детали Транзакции',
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
        recipientFullName: 'Полное имя получателя',
        recipientMobileNumber: 'Мобильный номер получателя',
        country: 'Страна',
        state: 'Штат/Область',
        city: 'Город',
        zipPostalCode: 'Почтовый индекс',
        streetLine: 'Адрес улицы',
        timeLeftToConfirmInvitation: 'Время на подтверждение приглашения',
        shippingPost: 'Доставка/Почта',
        shippingDelivery: 'Доставка',
        deliveryTimeToPost: 'Время до отправки',
        shippingCostQuestion: 'Стоимость доставки?',
        tooltips: {
            report: 'Сообщить о проблеме',
            chatWith: 'Чат с',
            edit: 'Редактировать транзакцию',
            close: 'Закрыть транзакцию'
        }
    },
    payment: {
        title: 'Оплата',
        paymentMethod: 'Способ оплаты',
        byWallet: 'Кошельком',
        byBank: 'Банком',
        myWalletBalance: 'Баланс моего кошелька',
        depositToWallet: 'Пополнить кошелек',
        walletPaymentNote: 'Нажав кнопку оплаты, {amount} будет списано с вашего кошелька.',
        insufficientBalance: 'Недостаточно средств',
        pleaseDepositMore: 'Пожалуйста, пополните кошелек для продолжения.',
        pay: 'Оплатить',
        processing: 'Обработка...',
        bankPaymentComingSoon: 'Оплата банком скоро',
        bankPaymentNote: 'Опция оплаты банком скоро будет доступна.',
        paymentSuccessful: 'Оплата успешна',
        paymentFailed: 'Ошибка оплаты',
        transactionCompleted: 'Транзакция успешно завершена',
        shareTransaction: 'Поделиться транзакцией',
        downloadReceipt: 'Скачать чек',
        backToTransactions: 'Назад к транзакциям',
        productPrice: 'Цена товара',
        shippingCost: 'Стоимость доставки',
        fee: 'Комиссия',
        total: 'Итого',
        shippingPaidBy: 'Доставку оплачивает {payer}',
        deliveryDetails: 'Детали доставки',
        deliveryAddress: 'Адрес доставки',
        timeToConfirm: 'Время для подтверждения',
        timeToPost: 'Время для отправки',
        shippingProvider: 'Служба доставки',
        continueToPayment: 'Продолжить оплату',
        paymentByWallet: 'Оплата кошельком',
        enterYourPin: 'Введите ваш PIN 1',
        verifyingPin: 'Проверка PIN...',
        walletDeductionNote: 'При нажатии кнопки оплаты {amount} будет списано с вашего кошелька.',
        paymentReceipt: 'Квитанция об оплате',
        amountPaid: 'Сумма оплаты',
        paidBy: 'Оплачено',
        paymentDate: 'Дата оплаты',
        showPaymentReceipt: 'Показать квитанцию об оплате',
        waiting: 'Ожидание',
        paid: 'Оплачено',
        cancelledToPay: 'Отменено к оплате',
        wallet: 'Кошелек',
        productSummary: 'Краткое описание продукта',
        price: 'Цена',
        totalAmount: 'Общая сумма',
        timeLeftToConfirm: 'Время до подтверждения',
        shippingPost: 'Доставка/Почта',
        shippingDelivery: 'Доставка',
        deliveryTimeToPost: 'Время до отправки',
        shippingCostQuestion: 'Стоимость доставки?',
        buyer: 'Покупатель',
        seller: 'Продавец',
        me: 'Я',
        continueToPay: 'Продолжить оплату',
        onlineBanking: 'Онлайн банкинг',
        visaMastercard: 'Visa/Mastercard',
        paymentByInvoice: 'Оплата по счету',
        invoiceSuccess: 'Счет успешно отправлен',
        invoiceNumber: 'Номер счета',
        sentToEmail: 'Отправлено на email'
    },
    update: {
        title: 'Доступно Обновление',
        message: 'Доступна новая версия. Обновите сейчас, чтобы получить новейшие функции.',
        update_now: 'Обновить Сейчас',
        later: 'Позже'
    },
    landing: {
        navigation: {
            logo: "SafePocket",
            home: "Главная",
            transactionRoadmap: "Процесс транзакции",
            features: "Функции",
            faq: "FAQ",
            contactUs: "Связаться с нами",
            signUp: "Регистрация",
            signIn: "Войти"
        },
        hero: {
            im: 'Я',
            title1: "Никогда не покупайте и не продавайте ",
            title2: "онлайн без SafePocket",
            sellerOption: "Продавец",
            buyerOption: "Покупатель",
            goodsPlaceholder: "Название товара",
            pricePlaceholder: "На сумму €",
            createTransaction: "Создать транзакцию"
        },
        transactionPath: {
            title: "Прозрачный и безопасный процесс покупки и продажи",
            description: "Escrow.Com - самый безопасный метод оплаты с точки зрения риска контрагента - защищает как покупателя, так и продавца, все средства хранятся на доверительном счете.",
            getStarted: "Начать сейчас"
        },
        paymentMethods: {
            title: "Различные и безопасные способы оплаты",
            description: "Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец.",
            visaTitle: "Visa/Mastercard",
            visaDescription: "Продавец должен отправить заказ после оплаты.",
            invoiceTitle: "Оплата по счету",
            invoiceDescription: "Продавец должен отправить заказ после оплаты.",
            bankingTitle: "Онлайн-банкинг",
            bankingDescription: "Продавец должен отправить заказ после оплаты."
        },
        features: {
            chat: "чат",
            chatDescription: "Продавец должен отправить заказ после оплаты. Продавец должен отправить заказ после оплаты. Продавец должен отправить заказ после оплаты.",
            wallet: "кошелек",
            availableFunds: "Доступные средства",
            walletWithdraw: "Вывод",
            walletDeposit: "Пополнение",
            walletDescription: "Продавец должен отправить заказ после оплаты. Продавец должен отправить заказ после оплаты. Продавец должен отправить заказ после оплаты.",
            featuresTitle: "функции",
            featuresDescription: "Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец."
        },
        faq: {
            lowFeesTitle: "Низкие комиссии",
            lowFeesDescription: "Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец. Транзакцию может создать как покупатель, так и продавец.",
            title: "Часто задаваемые вопросы",
            subtitle: "Вопросы, которые могут возникнуть у пользователей"
        },
        contact: {
            phone: "+98216624754",
            email: "info@safepocket.com",
            formEmailPlaceholder: "Email адрес*",
            formMessagePlaceholder: "Текст сообщения*",
            sendButton: "ОТПРАВИТЬ",
            contactTitle: "Свяжитесь с нами",
            contactDescription: "Вы можете использовать следующие методы для связи с нами. Поделитесь своими комментариями и предложениями"
        },
        footer: {
            safe: "БЕЗОПАСНЫЙ",
            pocket: "КОШЕЛЁК",
            tagline: "БЕЗОПАСНЫЕ ТРАНЗАКЦИИ",
            newsletter: "РАССЫЛКА",
            newsletterSubtext: "БЕЗ СПАМА. БЕЗ МУСОРА. БЕЗ ШУТОК.",
            newsletterPlaceholder: "Email адрес*",
            subscribe: "ПОДПИСАТЬСЯ",
            support: "ПОДДЕРЖКА",
            terms: "УСЛОВИЯ И ПОЛОЖЕНИЯ",
            about: "О НАС",
            poweredBy: "РАЗРАБОТАНО КОМАНДОЙ SAFEPOCKET"
        },
        chatSamples: {
            user1Message: "Привет, Араш! Пожалуйста, подтвердите транзакцию.",
            user2Message: "Привет, Давид! Хорошо, я подтверждаю сейчас."
        }
    },
    shipping: {
        trackingCode: 'Трек-код',
        website: 'Веб-сайт',
        description: 'Описание',
        details: 'Детали доставки',
        shippedAt: 'Отправлено в',
        receipt: 'Квитанция',
        pleaseUploadPostalReceipt: 'Пожалуйста, загрузите почтовую квитанцию.',
        uploadFile: 'Загрузить файл',
        postalReceipt: 'Почтовая квитанция',
        submitting: 'Отправка',
        done: 'Готово',
        fileTooLarge: 'Размер файла слишком большой. Максимум 5МБ.',
        shippingDetailsSubmitted: 'Детали доставки успешно отправлены!',
        errorSubmittingShipping: 'Ошибка при отправке деталей доставки. Попробуйте еще раз.'
    },
    shippingStep: {
        status: {
            waiting: 'Ожидание',
            sent: 'Отправлено',
            cancelled: 'Отменено к отправке'
        },
        showReceipt: 'Показать квитанцию об отправке',
        receiptTitle: 'Квитанция об отправке',
        packageShipped: 'Посылка отправлена',
        transactionIdLabel: 'ID транзакции',
        trackingCodeLabel: 'Код отслеживания',
        websiteLabel: 'Сайт доставки',
        shippedByLabel: 'Отправлено',
        shippingDateLabel: 'Дата отправки',
        productLabel: 'Продукт',
        descriptionLabel: 'Описание',
        receiptLabel: 'Квитанция об отправке',
        addressTitle: 'Адрес получателя',
        deliveryAddress: 'Адрес доставки'
    },
    deposit: {
        title: 'Пополнение',
        amount: 'Сумма',
        amountDescription: 'Пожалуйста, введите сумму, которую хотите внести.',
        paymentMethod: 'Способ оплаты',
        fee: 'Комиссия',
        totalPay: 'Итого к оплате',
        next: 'Далее',
        comingSoon: 'Скоро будет доступно',
        onlyInvoiceAllowed: 'В настоящее время доступна только оплата по счету.',
        invoiceSent: 'Счет отправлен на ваш email: {email}',
        invoiceFailed: 'Не удалось создать счет',
        invoiceError: 'Произошла ошибка при создании счета.'
    },
    privacy: {
        title: 'Политика конфиденциальности и использования данных',
        introduction: {
            title: 'Введение',
            content: 'Настоящая Политика конфиденциальности объясняет, как собираются и обрабатываются персональные данные на платформе SafePocket, принадлежащей и управляемой компанией DigiXpress OÜ (регистрационный номер 17068120), расположенной в Таллинне, Эстония. Компания обязуется защищать вашу конфиденциальность и обрабатывать персональные данные в соответствии с Общим регламентом по защите данных (GDPR) Европейского Союза и применимыми эстонскими законами.'
        },
        dataController: {
            title: 'Контролер данных',
            content: 'DigiXpress OÜ, как контролер данных, несет ответственность за сбор, использование и защиту персональных данных, предоставленных пользователями платформы SafePocket.'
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
            item1: 'Для подтверждения личности пользователя (KYC)',
            item2: 'Для облегчения и обеспечения безопасности транзакций между пользователями',
            item3: 'Для предотвращения мошенничества, отмывания денег и несанкционированного доступа',
            item4: 'Для улучшения нашей платформы и обслуживания клиентов',
            item5: 'Для соблюдения юридических обязательств'
        },
        legalBasis: {
            title: 'Правовая основа для обработки',
            item1: 'Согласие пользователя',
            item2: 'Выполнение договора',
            item3: 'Юридические обязательства',
            item4: 'Законные интересы'
        },
        dataSharing: {
            title: 'Обмен данными',
            content: 'SafePocket не передает ваши персональные данные третьим лицам, за исключением:',
            item1: 'Правоохранительным органам или судам по юридическому запросу или приказу',
            item2: 'С доверенными партнерами (например, поставщиками платежных услуг) в соответствии со строгими соглашениями об обработке данных'
        },
        dataRetention: {
            title: 'Хранение данных',
            content: 'Мы храним ваши данные столько времени, сколько необходимо для выполнения вышеуказанных целей или в соответствии с требованиями законодательства (например, правил бухгалтерского учета). Некоторые данные могут храниться до 5 лет после закрытия счета, в зависимости от юридических требований.'
        },
        yourRights: {
            title: 'Ваши права',
            intro: 'Вы имеете право:',
            item1: 'Получать доступ к своим персональным данным',
            item2: 'Исправлять неточные или неполные данные',
            item3: 'Запрашивать удаление ваших данных',
            item4: 'Отозвать согласие в любое время',
            item5: 'Подать жалобу в Инспекцию по защите данных Эстонии (info@aki.ee)'
        },
        security: {
            title: 'Меры безопасности',
            content: 'Мы принимаем соответствующие технические и организационные меры для обеспечения безопасности ваших данных, включая шифрование, защищенные серверы и контроль доступа.'
        },
        internationalTransfers: {
            title: 'Международные передачи',
            content: 'В случаях, когда данные передаются за пределы Европейской экономической зоны (ЕЭЗ), мы обеспечиваем адекватную защиту с помощью Стандартных договорных условий или других правовых механизмов.'
        },
        contact: {
            title: 'Контакт',
            intro: 'Если у вас есть какие-либо вопросы по поводу настоящей Политики конфиденциальности или того, как обрабатываются ваши персональные данные, пожалуйста, свяжитесь с нами по адресу:'
        }
    },
    agreement: {
        title: 'Соглашение о пользовании',
        about: {
            title: 'О КОМПАНИИ',
            p1: '1.1 SafePocket.eu — это цифровая платформа, разработанная и управляемая компанией DigiXpress OÜ (регистрационный номер: 17068120), зарегистрированной в соответствии с законодательством Эстонии, с юридическим адресом: Tedre tn 27-35, 11311 Таллинн, Эстония.',
            p2: '1.2 Платформа выступает в качестве безопасного посредника между покупателями и продавцами, временно удерживая средства на эскроу-счете до успешного завершения транзакции.'
        },
        account: {
            title: 'РЕГИСТРАЦИЯ АККАУНТА И БЕЗОПАСНОСТЬ',
            p1: '2.1 Для использования SafePocket пользователи должны зарегистрироваться и войти в систему, используя действительный адрес электронной почты, и пройти верификацию KYC (Знай своего клиента).',
            p2: '2.2 Пользователи несут ответственность за сохранность своих учетных данных. Любая деятельность, осуществляемая через их аккаунт, считается их ответственностью.',
            p3: '2.3 Пользователи могут запросить удаление аккаунта, связавшись со службой поддержки по адресу support@safepocket.eu, при условии отсутствия активных транзакций и нулевого баланса кошелька.'
        },
        transaction: {
            title: 'ПРОЦЕСС ТРАНЗАКЦИИ',
            p1: '3.1 Транзакции могут проводиться только в евро (EUR).',
            p2: '3.2 Средства переводятся только после того, как покупатель подтвердит получение товара и выразит свое удовлетворение.',
            p3: '3.3 Если покупатель не отвечает в установленный срок или отказывается подтвердить транзакцию без уважительной причины, SafePocket.eu имеет право рассмотреть все представленные доказательства и принять справедливое решение. В случаях, когда покупатель не отвечает, система может подтвердить транзакцию в пользу продавца и перевести средства на кошелек продавца.',
            p4: '3.4 Все комиссии за вывод средств, будь то при отмене или подтверждении транзакции, автоматически рассчитываются и применяются системой по наименьшей доступной ставке либо к покупателю, либо к продавцу.'
        },
        fees: {
            title: 'КОМИССИИ',
            p1: '4.1 SafePocket.eu может взимать комиссию за обслуживание транзакций. Эти комиссии раскрываются в процессе транзакции и варьируются в зависимости от размера транзакции и уровня пользователя.'
        },
        safety: {
            title: 'БЕЗОПАСНОСТЬ И ПРЕДОТВРАЩЕНИЕ МОШЕННИЧЕСТВА',
            p1: '5.1 Все коммуникации и платежи, связанные с транзакциями, должны происходить на платформе SafePocket.',
            p2: '5.2 Пользователям рекомендуется хранить все сообщения, связанные с транзакциями, в приложении, чтобы при необходимости помочь в разрешении споров.',
            p3: '5.3 Платформа использует автоматический мониторинг на основе рисков и оставляет за собой право приостанавливать транзакции для дальнейшей проверки.'
        },
        dispute: {
            title: 'РАЗРЕШЕНИЕ СПОРОВ',
            p1: '6.1 В случае спора и покупатель, и продавец должны предоставить документацию.',
            p2: '6.2 SafePocket будет выступать в качестве нейтрального посредника и примет решение на основе представленных доказательств.'
        },
        liability: {
            title: 'ОТВЕТСТВЕННОСТЬ',
            p1: '7.1 SafePocket не является стороной договора купли-продажи между пользователями. Он только облегчает удержание и выплату средств.',
            p2: '7.2 SafePocket не гарантирует качество или законность товаров, обмененных через платформу.'
        },
        responsibilities: {
            title: 'ОБЯЗАННОСТИ ПОЛЬЗОВАТЕЛЯ',
            p1: '8.1 Пользователи должны действовать добросовестно и соблюдать все применимые законы ЕС и Эстонии.',
            p2: '8.2 Запрещенные действия включают, но не ограничиваются мошенничеством, домогательством, размещением незаконного контента, отмыванием денег и использованием поддельных документов.',
            p3: '8.3 Запрещенные товары включают оружие, контрафактные товары, материалы для взрослых, контролируемые вещества и все, что нарушает правила ЕС.'
        },
        termination: {
            title: 'ПРЕКРАЩЕНИЕ И ПРИОСТАНОВКА ДЕЙСТВИЯ АККАУНТА',
            p1: '9.1 SafePocket может приостановить или прекратить действие аккаунтов, нарушающих условия, в том числе тех, которые уличены в мошенническом или оскорбительном поведении.'
        },
        data: {
            title: 'ОБРАБОТКА ДАННЫХ И КОНФИДЕНЦИАЛЬНОСТЬ',
            p1: '10.1 DigiXpress OÜ, как контролер данных, обрабатывает персональные данные в соответствии с Общим регламентом по защите данных ЕС (GDPR).',
            p2: '10.2 Собираемые данные включают, но не ограничиваются, данными для верификации личности, историей транзакций и сообщениями на платформе.',
            p3: '10.3 Данные могут быть переданы правоохранительным органам или судам по юридическому запросу. Доверенные партнеры могут привлекаться для содействия в предоставлении услуг, все в соответствии с соглашениями, соответствующими GDPR.',
            p4: '10.4 Пользователи имеют право запрашивать удаление своих данных, если их хранение не требуется по закону (например, по законам о бухгалтерском учете).'
        },
        modifications: {
            title: 'ИЗМЕНЕНИЯ В УСЛОВИЯХ',
            p1: '11.1 SafePocket оставляет за собой право изменять эти условия в любое время. Обновления будут сообщаться через платформу.'
        },
        governingLaw: {
            title: 'ПРИМЕНИМОЕ ПРАВО',
            p1: '12.1 Эти условия регулируются законодательством Эстонии. Споры разрешаются в Харьюском уездном суде, если не будут урегулированы мирным путем.'
        },
        contact: {
            title: 'Контакт: '
        }
    }
};
