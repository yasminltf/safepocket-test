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
        }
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
        edit: 'Изменить',
        close: 'Закрыть',
        save: 'Сохранить',
        cancel: 'Отмена',
        version: 'Версия',
        pending: 'В ожидании',
        verified: 'Подтверждено',
        off: 'Выкл',
        on: 'Вкл',
        or: 'Или',
        acceptAndActivate: 'Принять и активировать',
        unableToAccessCamera: 'Не удалось получить доступ к камере. Пожалуйста, проверьте разрешения камеры в настройках.',
        acceptAndContinue: 'Принять и продолжить',
        recording: 'Запись',
        stopRecording: 'Остановить запись',
        record: 'Запись',
        yourBrowserDoesNotSupportTheVideoTag: 'Ваш браузер не поддерживает видеотег.',
        acceptAndUpload: 'Принять и загрузить',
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
        userAgreement: 'Пользовательское соглашение',
        privacyPolicy: 'Политика конфиденциальности',
        collapse: 'Свернуть',
        cameraPermissionDenied: 'Доступ к камере запрещен. Пожалуйста, включите разрешения камеры в настройках для продолжения.',
        noCameraFound: 'Камера не найдена на вашем устройстве.',
        tapToStartCamera: 'Нажмите, чтобы включить камеру',
        cameraInUse: 'Камера в данный момент используется другим приложением. Пожалуйста, закройте другие приложения, которые могут использовать камеру.'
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
                successful: 'Успешно'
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
        searchPlaceholder: 'Поиск',
        messagePlaceholder: 'Введите сообщение...',
        buyer: 'Покупатель',
        seller: 'Продавец',
        steps: {
            confirmation: 'Подтверждение',
            buyerPayment: 'Оплата',
            sellerSend: 'Отправка',
            buyerReceive: 'Получение',
            completed: 'Завершено'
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
            waitingPayment: 'Ожидание оплаты',
            successful: 'Успешно',
            canceled: 'Отменено',
            pendingJoin: 'Ожидание вашего присоединения',
            pending_join: 'Ожидание вашего присоединения',
            shipped: 'Отправлено',
            delivered: 'Доставлено',
            expired: 'Истекло',
            dispute: 'Спор',
            refunded: 'Возвращено'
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
                deliveryAddress: 'Адрес Доставки',
                deliveryAddressDescription: 'Пожалуйста, Укажите Адрес Доставки.',
                shipping: 'Доставка/Почта',
                shippingDescription: 'Пожалуйста, Укажите Службу Доставки.',
                timeToConfirm: 'Время на Подтверждение Приглашения',
                timeToConfirmDescription: 'Пожалуйста, Укажите Время на Подтверждение.',
                descriptionAndFile: 'Описание и Файл',
                descriptionAndFileDescription: 'Пожалуйста, Добавьте Описание и Файлы.',
                descriptionAdded: 'Описание Добавлено'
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
        }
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
};
