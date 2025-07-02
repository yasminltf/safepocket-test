export default {
    currency: {
        dollar: '€',
        euro: '€',
        pound: '£'
    },
    menu: {
        title: 'Menüü',
        settings: 'Seaded',
        userAgreement: 'Kasutajatingimused',
        privacyPolicy: 'Privaatsuspoliitika',
        signOut: 'Logi välja'
    },
    toast: {
        success: 'Õnnestus',
        error: 'Viga',
        warning: 'Hoiatus',
        info: 'Teave',
        close: 'Sulge',
        phoneVerificationSent: 'Kinnituskood saadeti teie telefonile',
        phoneVerificationSuccess: 'Telefoninumber kinnitatud edukalt',
        phoneVerificationError: 'Telefoninumbri kinnitamine ebaõnnestus',
        phoneUpdateSuccess: 'Telefoninumber uuendatud edukalt',
        nameUpdateSuccess: 'Nimi uuendatud edukalt',
        dobUpdateSuccess: 'Sünniaeg uuendatud edukalt',
        genderUpdateSuccess: 'Sugu uuendatud edukalt',
        profileImageUpdateSuccess: 'Profiilipilt uuendatud edukalt',
        genericError: 'Tekkis viga. Palun proovige uuesti.',
        sessionTerminated: 'Seanss lõpetatud edukalt',
        passwordChanged: 'Parool muudetud edukalt',
        pinChanged: 'PIN-kood muudetud edukalt'
    },
    settings: {
        darkMode: 'Tume režiim',
        language: 'Keel',
        security: 'Turvalisus',
        devices: 'Seadmed',
        languageDescription: 'Palun valige oma keel.',
        thisDevice: 'See Seade',
        otherDevices: 'Teised Seadmed',
        terminateSession: 'Lõpeta Sessioon',
        terminateSessionDescription: 'Oled kindel, et soovid lõpetada selle sessiooni?',
        terminateSessionConfirm: 'Jah, Lõpeta Sessioon',
        deviceDetails: 'Seadme Üksikasjad',
        // Security Settings
        password: 'Parool',
        changePassword: 'Muuda Parooli',
        createPassword: 'Loo Parool',
        oldPassword: 'Vana Parool',
        newPassword: 'Uus Parool',
        confirmNewPassword: 'Kinnita Uus Parool',
        enterOldPassword: 'Sisesta oma vana parool',
        enterNewPassword: 'Sisesta oma uus parool',
        reEnterNewPassword: 'Sisesta uuesti oma uus parool',
        noPasswordDescription: 'Logisid sisse {provider}ga. Loo parool oma konto turvamiseks.',
        passwordCreatedSuccess: 'Parool loodud edukalt',
        passwordUpdatedSuccess: 'Parool uuendatud edukalt',
        twoFactor: '2-Astmeline Kinnitamine',
        enterCode: 'Sisesta Kood',
        enterVerificationCode: 'Sisesta kinnituskood',
        pinCode: 'PIN-kood',
        pinCodeDescription: 'Peate Registreerima Oma Soovitud PIN-koodi. Küsime Teilt PIN-koodi1 Tehingute Kinnitamiseks Ja Rakendusse Sisselogimiseks. Kasutame PIN-koodi2 PIN-koodi1 Lähtestamiseks Juhul Kui Unustate.',
        createPin: 'Loo Oma PIN',
        confirmPin: 'Kinnita Oma PIN',
        forgotPin: 'Unustasin PIN-koodi',
        forgotPincode: 'Unustasin PIN-koodi',
        forgotPinDescription: 'Kui Unustate Oma PIN-koodi Ja Soovite Uut PIN-koodi, Võtke Ühendust Toega.',
        twoFactorDescription: '2-Astmeline Kinnitamine, Teie Kontole Sisselogimiseks Saadetakse Parool E-posti Aadressile',
        twoFactorDescription2: 'ja teil tuleb sisestada parool e-posti aadressilt.'
    },
    profile: {
        title: 'Profiil',
        personalinformation: 'Isiklik informatsioon',
        level: 'Tase',
        verification: 'Kinnitamine',
        address: 'Aadress',
        bank: 'Pank',
        support: 'Tugi',
        userId: 'Kasutaja ID',
        completedTransactions: 'Lõpetatud tehingud',
        totalTransactions: 'Tehingud kokku',
        review: 'Ülevaade',
        notVerified: 'Kinnitamata',
        notSet: 'Määramata',
        personalInformation: 'Isiklik informatsioon',
        starter: 'Algaja',
        intermediate: 'Keskmine',
        advanced: 'Edasijõudnud',
        trustedMerchant: 'Usaldusväärne kaupmees',
        email: 'E-post',
        fullName: 'Täisnimi',
        phoneNumber: 'Telefoninumber',
        dateOfBirth: 'Sünniaeg',
        gender: 'Sugu',
        profileImage: 'Profiilipilt',
        nameModal: {
            firstName: 'Eesnimi',
            middleName: 'Keskmine nimi',
            lastName: 'Perekonnanimi',
            nameDescription: 'Palun sisestage oma täisnimi. Seda teavet kasutatakse teie tuvastamiseks süsteemis.'
        },
        phoneModal: {
            title: 'Telefoni Kinnitamine',
            phoneDescription: 'Palun sisesta oma telefoninumber. Saadame sellele numbrile kinnituskoodi.',
            phoneNumber: 'Telefoninumber',
            sendCode: 'Saada Kood',
            invalidEstonianNumber: 'Palun sisesta kehtiv Eesti mobiiltelefoni number, mis algab 5-ga',
            invalidNumberDev: 'Palun sisesta vähemalt 5 numbrit',
            verificationInfo: 'Praegu toetame ainult Eesti mobiiltelefoni numbreid. Kinnituskood saadetakse SMS-i teel.',
            verificationInfoDev: 'Testrežiim on aktiivne. Tegelikku SMS-i ei saadeta, kuid kood logitakse serveri logidesse.'
        },
        otpModal: {
            title: 'Kinnita Kood',
            enterVerificationCode: 'Sisesta kinnituskood, mis saadeti numbrile',
            verify: 'Kinnita',
            resend: 'Saada Kood Uuesti',
            codeValidTime: 'Kinnituskood kehtib 10 minutit'
        },
        invalidPhoneData: 'Vigased telefoninumbri andmed. Palun proovi uuesti.',
        sendCodeFailed: 'Kinnituskoodi saatmine ebaõnnestus. Palun proovi uuesti.',
        verificationFailed: 'Kinnitamine ebaõnnestus. Palun kontrolli koodi ja proovi uuesti.',
        networkError: 'Võrgu viga. Palun kontrolli oma internetiühendust ja proovi uuesti.',
        invalidVerificationCode: 'Vale kinnituskood. Palun proovi uuesti.',
        dateOfBirthModal: {
            title: 'Sünniaeg',
            day: 'Päev',
            month: 'Kuu',
            year: 'Aasta',
            save: 'Salvesta',
            ageError: 'Sa pead olema vähemalt 18-aastane, et seda teenust kasutada',
            ageRequirement: 'Sa pead olema vähemalt 18-aastane'
        },
        genderModal: {
            title: 'Sugu',
            male: 'Mees',
            female: 'Naine',
            other: 'Muu'
        },
        profileImageModal: {
            title: 'Profiilipilt',
            description: 'Laadi üles profiilipilt, et isikupärastada oma kontot. See pilt on nähtav teistele kasutajatele.',
            dragAndDrop: 'Lohista oma pilt siia või',
            browseFiles: 'Sirvi faile',
            maxSize: 'Maksimaalne faili suurus: 5MB',
            uploadButton: 'Laadi pilt üles',
            invalidImageType: 'Vale failitüüp. Palun laadige üles pilt.',
            imageTooLarge: 'Pilt on liiga suur. Maksimaalne suurus on 5MB.',
            changeImage: 'Muuda pilti',
            addImage: 'Lisa pilt'
        }
    },
    address: {
        title: 'Aadress',
        addNew: 'Lisa Uus Aadress',
        recipientName: 'Saaja Täisnimi',
        recipientPhone: 'Saaja Mobiilinumber',
        country: 'Riik',
        state: 'Maakond',
        city: 'Linn',
        zipCode: 'Postiindeks',
        streetLine: 'Tänav',
        waiting: 'Ootel',
        verified: 'Kinnitatud',
        office: 'Kontor',
        home: 'Kodu'
    },
    devices: {
        title: 'Seadmed',
        thisDevice: 'See Seade',
        otherDevices: 'Teised Seadmed:',
        androidVersion: 'Androidi Versioon',
        location: 'Asukoht',
        lastActive: 'Viimati Aktiivne',
        terminateSession: 'Lõpeta Sessioon',
        terminating: 'Lõpetan...'
    },
    signOut: {
        title: 'Jäta Sisselogimisinfo Meelde?',
        description: 'Saad Järgmine Kord Sisse Logida Ilma Kasutajanime Ja Paroolita.',
        rememberAndSignOut: 'Jäta Meelde Ja Logi Välja',
        signOut: 'Logi Välja'
    },
    language: {
        title: 'Keel',
        selectPrompt: 'Palun Vali Oma Keel.',
        english: 'Inglise',
        estonian: 'Eesti',
        russian: 'Vene'
    },
    common: {
        done: 'Valmis',
        continue: 'Jätka',
        edit: 'Muuda',
        close: 'Sulge',
        save: 'Salvesta',
        cancel: 'Tühista',
        version: 'Versioon',
        pending: 'Ootel',
        verified: 'Kinnitatud',
        off: 'Väljas',
        on: 'Sees',
        or: 'Või',
        acceptAndActivate: 'Nõustu ja Aktiveeri',
        unableToAccessCamera: 'Kaamerale ei saa ligi. Palun veendu, et kaamera load on antud.',
        cameraPermissionDenied: 'Kaamera juurdepääs keelati. Jätkamiseks lubage kaamera õigused seadetes.',
        noCameraFound: 'Teie seadmest ei leitud kaamerat.',
        tapToStartCamera: 'Puudutage kaamera käivitamiseks',
        acceptAndContinue: 'Nõustu ja Jätka',
        recording: 'Salvestamine',
        stopRecording: 'Lõpeta Salvestamine',
        record: 'Salvesta',
        yourBrowserDoesNotSupportTheVideoTag: 'Sinu brauser ei toeta video silti.',
        acceptAndUpload: 'Nõustu ja Lae Üles',
        upload: 'Lae Üles',
        addNewAddress: 'Lisa Uus Aadress',
        more: 'Rohkem',
        address: 'Aadress',
        ticket: 'Pilet',
        home: 'Kodu',
        wallet: 'Rahakott',
        transaction: 'Tehing',
        chat: 'Vestlus',
        profile: 'Profiil',
        userAgreement: 'Kasutajaleping',
        privacyPolicy: 'Privaatsuspoliitika',
        collapse: 'Ahenda',
        cameraInUse: 'Kaamera on hetkel teise rakenduse poolt kasutusel. Palun sulge teised rakendused, mis võivad kaamerat kasutada.',
        delete: 'Kustuta',
        confirm: 'Kinnita',
        back: 'Tagasi',
        confirmed: 'Kinnitatud'
    },
    auth: {
        login: 'Logi sisse',
        signup: 'Registreeri',
        loginWithFacebook: 'Logi sisse Facebookiga',
        loginWithGoogle: 'Logi sisse Google\'iga',
        signupWithFacebook: 'Registreeri Facebookiga',
        signupWithGoogle: 'Registreeri Google\'iga',
        welcomeBack: 'Tere tulemast tagasi! 👋',
        enterEmail: 'Sisesta oma e-post',
        enterPassword: 'Sisesta oma parool',
        enterFullName: 'Sisesta oma täisnimi',
        rememberMe: 'Jäta mind meelde',
        forgotPassword: 'Unustasid parooli?',
        acceptTerms: 'Nõustun kasutustingimuste ja privaatsuspoliitikaga',
        verificationLinkSent: 'Kinnituslink saadetud',
        verificationEmailSent: 'Saatsime kinnituslingi aadressile',
        checkEmailAndClick: 'Palun kontrolli oma e-posti ja kliki lingil, et registreerimine lõpetada.',
        didntReceiveEmail: 'Ei saanud e-kirja? Proovi uuesti'
    },
    verification: {
        passport: 'Pass',
        nationalId: 'ID-kaart',
        drivingLicense: 'Juhiluba',
        selfie: 'Selfie',
        front: 'Esikülg',
        back: 'Tagakülg',
        pending: 'Ootel',
        verified: 'Kinnitatud',
        incomplete: 'Pooleli',
        document: 'Dokument',
        countriesSupported: 'riiki toetatud'
    },
    wallet: {
        deposit: {
            title: 'Sissemakse',
            amount: 'Sissemakse Summa',
            amountDescription: 'Palun Sisesta Sissemakse Summa',
            paymentMethod: 'Makseviis',
            fee: 'Tasu',
            onlineBanking: 'Internetipank',
            card: 'Visa/Mastercard',
            invoice: 'Arve Alusel Maksmine',
            next: 'Edasi',
            pay: 'Maksa',
            totalPay: 'Kokku Maksta'
        },
        withdraw: {
            title: 'Väljamakse',
            preWithdrawTitle: 'Väljamakse Eelvaade',
            amount: 'Summa',
            amountDescription: 'Sisesta väljamakse summa',
            requestedAmount: 'Taotletud Summa',
            bankName: 'Panga Nimi',
            iban: 'IBAN',
            fullName: 'Täisnimi',
            fee: 'Teenustasu',
            theAmountYouReceive: 'Summa, Mille Saate',
            withdrawButton: 'Võta Välja',
            enterPin: 'Sisesta PIN-kood',
            bankAccount: 'Pangakonto',
            bankAccountDescription: 'Vali oma pangakonto',
            addBank: 'Lisa Pangakonto',
            confirmToReceive: 'Kinnita Saamine',
            yourBalance: 'Teie Saldo',
            successTitle: 'Edukas Väljamakse Taotlus',
            successDescription: 'Saate 1 Kuni 3 Tööpäeva Jooksul.'
        },
        transactions: 'Tehingud',
        amount: 'Summa',
        index: {
            title: 'Rahakott',
            availableBalance: 'Saadaolev Saldo',
            allTransactions: 'Kõik Tehingud',
            pendingTransactions: 'Ootel Tehingud',
            completedTransactions: 'Lõpetatud Tehingute Ajalugu',
            pending: 'Ootel',
            filters: 'Filtrid',
            deposit: 'Sissemakse',
            withdraw: 'Väljamakse',
            noTransactions: 'Teil pole veel tehinguid',
            noPendingTransactions: 'Teil pole veel ootel tehinguid',
            noCompletedTransactions: 'Teil pole veel lõpetatud tehinguid'
        }
    },
    navigation: {
        home: 'Kodu',
        wallet: 'Rahakott',
        transaction: 'Tehing',
        chat: 'Vestlus',
        profile: 'Profiil'
    },
    dashboard: {
        title: 'Avaleht',
        transactions: {
            title: 'Tehingud',
            noTransactions: 'Teil pole veel tehinguid',
            createNew: 'Loo Uus Tehing',
            seeDetails: 'Vaata Detaile'
        },
        wallet: {
            title: 'Minu Rahakott',
            balance: 'Saldo'
        },
        history: {
            title: 'Tehingute Ajalugu',
            seeDetails: 'Vaata Detaile',
            requestTo: 'Taotlus',
            transactionId: 'ID',
            stepDetails: 'Etapi üksikasjad tulevad siia...',
            status: {
                successful: 'Edukas',
                pending: 'Ootel',
                canceled: 'Tühistatud'
            },
            steps: {
                initiated: 'Algatatud',
                processing: 'Töötlemine',
                completed: 'Lõpetatud'
            },
            send: 'Saada',
            receive: 'Võta Vastu'
        }
    },
    chat: {
        title: 'Vestlus',
        searchPlaceholder: 'Otsi',
        messagePlaceholder: 'Kirjuta sõnum...',
        buyer: 'Ostja',
        seller: 'Müüja',
        steps: {
            confirmation: 'Kinnitus',
            buyerPayment: 'Ostja Makse',
            sellerSend: 'Müüja Saatmine',
            buyerReceive: 'Ostja Vastuvõtt',
            completed: 'Lõpetatud',
            confirmed: 'Kinnitatud',
            waitingConfirmation: 'Ootan Kinnitust',
            waitingForYourPayment: 'Ootan Teie Makset',
            buyerAndSellerMustConfirmTransactionBy: 'Ostja ja müüja peavad tehingu kinnitama',
            buyerMustPayBy: 'Ostja peab tehingu eest maksma',
            pay: 'Maksa',
            sellerMustSendBy: 'Müüja peab toote saatma',
            markAsSent: 'Märgi Saadetud',
            confirmDeliveryReceived: 'Palun kinnitage, et olete toote ohutult kätte saanud.'
        },
        popups: {
            confirmation: {
                title: 'Kas nõustute tehinguga?',
                message: 'Teil on aega kuni {time} tehingu kinnitamiseks. Vastasel juhul tühistatakse tehing pärast määratud aega automaatselt.',
                confirm: 'Nõustu',
                refuse: 'Keeldu'
            },
            address: {
                title: 'Valige tarneaadress',
                message: 'Palun valige aadress, kuhu soovite toodet saada.',
                confirm: 'Kinnita',
                refuse: 'Tühista',
                addNew: 'Lisa uus aadress'
            },
            payment: {
                title: 'Makse kinnitus',
                message: 'Teil on aega kuni {time} ${price} maksmiseks. Vastasel juhul tühistatakse tehing pärast määratud aega automaatselt.',
                pay: 'Maksa kohe',
                refuse: 'Tühista'
            },
            shipping: {
                title: 'Tarneinfo',
                message: 'Palun oodake, kuni {sellerName} saadab toote. Müüjal on aega kuni {time} paki saatmiseks.',
                close: 'Sulge'
            },
            shippingReceipt: {
                title: 'Saatmiskviitung',
                trackingCode: 'Jälgimiskood',
                viewReceipt: 'Vaata kviitungit',
                description: 'Toode toimetati postkontorisse, nagu on näidatud alloleval pildil.'
            },
            deliveryConfirmation: {
                title: 'Kättetoimetamise kinnitus',
                message: 'Kas olete toote ohutult kätte saanud?',
                confirm: 'Jah, sain kätte',
                reportProblem: 'Teata probleemist',
                uploadFile: 'Lae fail üles'
            }
        },
        tooltips: {
            report: 'Teata probleemist',
            chatWith: 'Vestlus ',
            edit: 'Muuda tehingut',
            close: 'Sulge tehing'
        }
    },
    transaction: {
        title: 'Tehingud',
        newTransaction: 'Uus tehing',
        requestTo: 'Päring',
        details: 'Tehingu üksikasjad',
        id: 'Tehingu ID',
        recent_transactions: 'Tehingud, mida sa oled tehinguga läbi viinud',
        deliveryAddressPopup: {
            newAddress: 'Uus aadress',
            savedAddress: 'Salvestatud aadress'
        },
        addBuyerModal: {
            title: 'Lisa Ostja',
            subtitle: 'Palun määra, kellega soovid tehingu läbi viida.'
        },
        tabs: {
            product: 'Toode',
            parties: 'Osapooled',
            delivery: 'Tarne'
        },
        status: {
            waitingPayment: 'Ootan makset',
            successful: 'Edukas',
            canceled: 'Tühistatud',
            pendingJoin: 'Ootan sinu liitumist',
            pending_join: 'Ootan sinu liitumist',
            shipped: 'Saadetud',
            delivered: 'Kättetoimetatud',
            expired: 'Aegunud',
            dispute: 'Vaidlus',
            refunded: 'Tagastatud'
        },
        productInfo: 'Toote informatsioon',
        productName: 'Toote nimi',
        category: 'Kategooria',
        productLink: 'Toote link',
        description: 'Kirjeldus',
        parties: 'Osapooled',
        role: {
            buyer: 'Ostja',
            seller: 'Müüja'
        },
        waitingForYou: 'Ootab sind',
        joinToComplete: 'Liitu tehingu lõpetamiseks',
        deliveryInfo: 'Tarne informatsioon',
        deliveryAddress: 'Tarneaadress',
        shippingProvider: 'Transpordiettevõte',
        shippingPayer: 'Transpordi maksja',
        buyerPays: 'Ostja maksab transpordi eest',
        sellerPays: 'Müüja maksab transpordi eest',
        timeToPost: 'Aeg postitamiseks',
        timeToConfirm: 'Aeg kinnitamiseks',
        paymentInfo: 'Makse informatsioon',
        productPrice: 'Toote hind',
        shippingCost: 'Transpordi kulu',
        platformFee: 'Platvormi tasu',
        total: 'Kokku',
        createdAt: 'Loodud',
        joinTransaction: 'Liitu tehinguga',
        joinConfirmation: 'Tehinguga liitumise kinnitus',
        joinConfirmationText: 'Tehinguga liitudes nõustud tingimustega. Pärast liitumist saad teise osapoolega suhelda ja tehinguga jätkata.',
        confirm: 'Kinnita',
        cancel: 'Tühista',
        filter: 'Filter',
        search: 'Otsi tehinguid...',
        create: {
            title: 'Loo Uus Tehing',
            product: {
                title: 'Pealkiri',
                titleDescription: 'Palun Määra Toote Pealkiri.',
                category: 'Kategooria',
                categoryDescription: 'Palun Määra Toote Kategooria Tüüp.',
                condition: 'Tüüp',
                new: 'Uus',
                used: 'Kasutatud',
                link: 'Toote Link',
                linkDescription: 'Palun Määra Toote Link.',
                price: 'Hind',
                priceDescription: 'Palun Määra Toote Hind.'
            },
            parties: {
                myRole: 'Minu Roll',
                buyer: 'Ostja',
                seller: 'Müüja',
                addBuyer: 'Lisa Ostja',
                addSeller: 'Lisa Müüja',
                selectParty: 'Palun vali tehingu jaoks {role}',
                publicAccess: 'Avalik Juurdepääsuga Tehing',
                forPublicJoining: 'Avalikuks Liitumiseks'
            },
            delivery: {
                deliveryAddress: 'Tarneaadress',
                deliveryAddressDescription: 'Palun Määra Tarneaadress.',
                shipping: 'Saatmine/Post',
                shippingDescription: 'Palun Määra Transpordiettevõte.',
                timeToConfirm: 'Aeg Kutse Kinnitamiseks',
                timeToConfirmDescription: 'Palun Määra Aeg Kinnitamiseks.',
                descriptionAndFile: 'Kirjeldus ja Fail',
                descriptionAndFileDescription: 'Palun Lisa Kirjeldus ja Failid.',
                descriptionAdded: 'Kirjeldus Lisatud'
            },
            next: 'Edasi',
            previous: 'Tagasi',
            create: 'Loo',
            success: {
                title: 'Tehing Edukalt Loodud',
                description: 'Sinu tehing on edukalt loodud. {buyerName}-l on {timeToConfirm} kutse kinnitamiseks.',
                viewTransaction: 'Vaata Tehingut',
                backToHome: 'Tagasi Avavaatele'
            },
            error: 'Tehingu loomisel tekkis viga'
        }
    },
    update: {
        title: 'Uuendus Saadaval',
        message: 'Uus versioon on saadaval. Uuenda kohe, et saada uusimad funktsioonid.',
        update_now: 'Uuenda Kohe',
        later: 'Hiljem'
    },
    landing: {
        navigation: {
            logo: "SafePocket",
            home: "Kodu",
            transactionRoadmap: "Tehinguprotsess",
            features: "Funktsioonid",
            faq: "KKK",
            contactUs: "Võta meiega ühendust",
            signUp: "Registreeru",
            signIn: "Logi sisse"
        },
        hero: {
            im: 'Ma olen',
            title1: "Ära kunagi osta ega müü ",
            title2: "veebis ilma SafePocketi kasutamata",
            sellerOption: "Müüja",
            buyerOption: "Ostja",
            goodsPlaceholder: "Kauba nimi",
            pricePlaceholder: "Summas €",
            createTransaction: "Loo tehing"
        },
        transactionPath: {
            title: "Läbipaistev ja turvaline ostu-müügiprotsess",
            description: "Escrow.Com on maailma turvalisim makseviis vastaspoolte riski seisukohalt - kaitseb nii ostjat kui müüjat, kõik vahendid hoitakse usalduskontol.",
            getStarted: "Alusta kohe"
        },
        paymentMethods: {
            title: "Erinevad ja turvalised makseviisid",
            description: "Tehingu võib luua ostja või müüja. Tehingu võib luua ostja või müüja. Tehingu võib luua ostja või müüja.",
            visaTitle: "Visa/Mastercard",
            visaDescription: "Müüja peab tellimuse saatma peale makset.",
            invoiceTitle: "Arve järgi makse",
            invoiceDescription: "Müüja peab tellimuse saatma peale makset.",
            bankingTitle: "Internetipangandus",
            bankingDescription: "Müüja peab tellimuse saatma peale makset."
        },
        features: {
            chat: "vestlus",
            chatDescription: "Müüja peab tellimuse saatma peale makset. Müüja peab tellimuse saatma peale makset. Müüja peab tellimuse saatma peale makset.",
            wallet: "rahakott",
            availableFunds: "Saadaolevad vahendid",
            walletWithdraw: "Väljamakse",
            walletDeposit: "Sissemakse",
            walletDescription: "Müüja peab tellimuse saatma peale makset. Müüja peab tellimuse saatma peale makset. Müüja peab tellimuse saatma peale makset.",
            featuresTitle: "funktsioonid",
            featuresDescription: "Tehingu võib luua nii ostja kui müüja. Tehingu võib luua nii ostja kui müüja. Tehingu võib luua nii ostja kui müüja."
        },
        faq: {
            lowFeesTitle: "Madalad tehingutasud",
            lowFeesDescription: "Tehingu võib luua nii ostja kui müüja. Tehingu võib luua nii ostja kui müüja. Tehingu võib luua nii ostja kui müüja. Tehingu võib luua nii ostja kui müüja.",
            title: "Korduma kippuvad küsimused",
            subtitle: "Kasutajate kõige tavalisemad küsimused"
        },
        contact: {
            phone: "+98216624754",
            email: "info@safepocket.com",
            formEmailPlaceholder: "E-posti aadress*",
            formMessagePlaceholder: "Sõnumi tekst*",
            sendButton: "SAADA",
            contactTitle: "Võta meiega ühendust",
            contactDescription: "Meiega saab ühendust võtta järgmiste meetodite abil. Jaga oma kommentaare ja ettepanekuid"
        },
        footer: {
            safe: "TURVALINE",
            pocket: "RAHAKOTT",
            tagline: "TURVALISED TEHINGUD",
            newsletter: "UUDISKIRI",
            newsletterSubtext: "ILMA RÄMPSPOSTITA. ILMA JAMATA. ILMA NALJATA.",
            newsletterPlaceholder: "E-posti aadress*",
            subscribe: "TELLI",
            support: "TOE",
            terms: "TINGIMUSED JA REEGLID",
            about: "MEIST",
            poweredBy: "ARENDANUD SAFEPOCKETI MEESKOND"
        },
        chatSamples: {
            user1Message: "Tere Arash! Palun kinnitage tehing.",
            user2Message: "Tere David! Olgu, kinnitan kohe."
        }
    },
};
