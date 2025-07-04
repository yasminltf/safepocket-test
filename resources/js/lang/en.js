export default {
    currency: {
        dollar: '$',
        euro: '€',
        pound: '£'
    },
    menu: {
        title: 'Menu',
        settings: 'Settings',
        userAgreement: 'User Agreement',
        privacyPolicy: 'Privacy And Policy',
        signOut: 'Sign Out'
    },
    toast: {
        success: 'Success',
        error: 'Error',
        warning: 'Warning',
        info: 'Information',
        close: 'Close',
        phoneVerificationSent: 'Verification code sent to your phone',
        phoneVerificationSuccess: 'Phone number verified successfully',
        phoneVerificationError: 'Failed to verify phone number',
        phoneUpdateSuccess: 'Phone number updated successfully',
        nameUpdateSuccess: 'Name updated successfully',
        dobUpdateSuccess: 'Date of birth updated successfully',
        genderUpdateSuccess: 'Gender updated successfully',
        profileImageUpdateSuccess: 'Profile image updated successfully',
        genericError: 'An error occurred. Please try again.',
        sessionTerminated: 'Session terminated successfully',
        passwordChanged: 'Password changed successfully',
        pinChanged: 'PIN code changed successfully'
    },
    settings: {
        darkMode: 'Dark Mode',
        language: 'Language',
        security: 'Security',
        devices: 'Devices',
        languageDescription: 'Please Select Your Language.',
        thisDevice: 'This Device',
        otherDevices: 'Other Devices',
        terminateSession: 'Terminate Session',
        terminateSessionDescription: 'Are you sure you want to terminate this session?',
        terminateSessionConfirm: 'Yes, Terminate Session',
        deviceDetails: 'Device Details',
        password: 'Password',
        changePassword: 'Change Password',
        createPassword: 'Create Password',
        oldPassword: 'Old Password',
        newPassword: 'New Password',
        confirmNewPassword: 'Confirm New Password',
        enterOldPassword: 'Enter your old password',
        enterNewPassword: 'Enter your new password',
        reEnterNewPassword: 'Re-enter your new password',
        noPasswordDescription: 'You signed in with {provider}. Create a password to secure your account.',
        passwordCreatedSuccess: 'Password created successfully',
        passwordUpdatedSuccess: 'Password updated successfully',
        twoFactor: '2 Step Verification',
        enterCode: 'Enter Code',
        enterVerificationCode: 'Enter verification code',
        pinCode: 'Pin Code',
        pinCodeDescription: 'You Must Register Your Desired PIN Code. We Ask You For PIN Code1 To Confirm Transactions And Login To The Application. We Use PIN Code2 To Reset PIN Code1 In Case You Forget.',
        createPin: 'Create Your Pin',
        confirmPin: 'Confirm Your Pin',
        forgotPin: 'Forgot Pin',
        forgotPincode: 'Forgot Pincode',
        forgotPinDescription: 'If You Forget Your PIN Code And Receive A New PIN Code, Please Contact Support.',
        twoFactorDescription: 'In order to activate 2 factor authentication, a link will be sent to the email address',
        twoFactorDescription2: 'and you must click on the link to activate 2 factor authentication.'
    },
    profile: {
        title: 'Profile',
        personalinformation: 'Personal Information',
        level: 'Level',
        verification: 'Verification',
        address: 'Address',
        bank: 'Bank',
        support: 'Support',
        userId: 'User ID',
        completedTransactions: 'Completed Transactions',
        totalTransactions: 'Total Transactions',
        review: 'Review',
        notVerified: 'Not Verified',
        notSet: 'Not Set',
        personalInformation: 'Personal Information',
        starter: 'Starter',
        intermediate: 'Intermediate',
        advanced: 'Advanced',
        trustedMerchant: 'Trusted Merchant',
        email: 'Email',
        fullName: 'Full Name',
        phoneNumber: 'Phone Number',
        dateOfBirth: 'Date of Birth',
        gender: 'Gender',
        profileImage: 'Profile Image',
        nameModal: {
            firstName: 'First Name',
            middleName: 'Middle Name',
            lastName: 'Last Name',
            nameDescription: 'Please enter your full name. This information will be used to identify you in the system.'
        },
        profileImageModal: {
            title: 'Profile Image',
            description: 'Upload a profile image to personalize your account. This image will be visible to other users.',
            dragAndDrop: 'Drag and drop your image here, or',
            browseFiles: 'Browse Files',
            maxSize: 'Maximum file size: 5MB',
            uploadButton: 'Upload Image',
            invalidImageType: 'Invalid file type. Please upload an image.',
            imageTooLarge: 'Image is too large. Maximum size is 5MB.',
            changeImage: 'Change Image',
            addImage: 'Add Image'
        },
        phoneModal: {
            title: 'Phone Verification',
            phoneDescription: 'Please enter your phone number. We will send a verification code to this number.',
            phoneNumber: 'Phone Number',
            sendCode: 'Send Code',
            invalidEstonianNumber: 'Please enter a valid Estonian mobile number starting with 5',
            invalidNumberDev: 'Please enter at least 5 digits',
            verificationInfo: 'Only Estonian mobile numbers are supported at this time. A verification code will be sent via SMS.',
            verificationInfoDev: 'Test mode is active. No actual SMS will be sent, but the code will be logged in your server logs.'
        },
        otpModal: {
            title: 'Verify Code',
            enterVerificationCode: 'Enter the verification code sent to',
            verify: 'Verify',
            resend: 'Resend Code',
            codeValidTime: 'Verification code is valid for 10 minutes'
        },
        invalidPhoneData: 'Invalid phone data. Please try again.',
        sendCodeFailed: 'Failed to send verification code. Please try again.',
        verificationFailed: 'Verification failed. Please check the code and try again.',
        networkError: 'Network error. Please check your internet connection and try again.',
        invalidVerificationCode: 'Invalid verification code. Please try again.',
        dateOfBirthModal: {
            title: 'Date Of Birth',
            day: 'Day',
            month: 'Month',
            year: 'Year',
            save: 'Save',
            ageError: 'You must be at least 18 years old to use this service',
            ageRequirement: 'You must be at least 18 years old'
        },
        genderModal: {
            title: 'Gender',
            male: 'Male',
            female: 'Female',
            other: 'Other'
        }
    },
    address: {
        title: 'Address',
        addNew: 'Add New Address',
        recipientName: "Recipient's Full Name",
        recipientPhone: "Recipient's Mobile Number",
        country: 'Country',
        state: 'State',
        city: 'City',
        zipCode: 'Zip/Postal Code',
        streetLine: 'Street Line',
        waiting: 'Waiting',
        verified: 'Verified',
        office: 'Office',
        home: 'Home',
        detailTitle: 'Address Detail',
        delivery: {
            title: 'Delivery Address',
            title2: 'Address title',
            description: 'Please enter your delivery address',
            recipientName: "Recipient's Full Name",
            recipientPhone: "Recipient's Mobile Number",
        }
    },
    devices: {
        title: 'Devices',
        thisDevice: 'This Device',
        otherDevices: 'Other Devices:',
        androidVersion: 'Android Version',
        location: 'Location',
        lastActive: 'Last Active',
        terminateSession: 'Terminate Session',
        terminating: 'Terminating...'
    },
    signOut: {
        title: 'Remember Sign In Info?',
        rememberAndSignOut: 'Remember And Sign Out',
        signOut: 'Sign Out',
        description: 'You will be able to sign in next time without having to enter your username or password.'
    },
    language: {
        title: 'Language',
        selectPrompt: 'Please Select Your Language.',
        english: 'English',
        estonian: 'Estonian',
        russian: 'Russian'
    },
    level: {
        starter: 'Starter',
        intermediate: 'Intermediate',
        advanced: 'Advanced',
        trustedMerchant: 'Trusted Merchant',
        joiningInBuyingAndSellingTransactions: 'Joining In Buying And Selling Transactions',
        createSalesTransaction: 'Create Sales Transaction',
        theWalletAmountCannotBeWithdrawn: 'The Wallet Amount Cannot Be Withdrawn.',
        maximumOneOpenTransaction: 'Maximum One Open Transaction',
        maximumTransactionAmount500Euros: 'Maximum Transaction Amount 500 Euros',
        maximumTransactionAmount1000Euros: 'Maximum Transaction Amount 1000 Euros',
        maximumTransactionAmount2000Euros: 'Maximum Transaction Amount 2000 Euros',
        maximumTransactionAmount5000Euros: 'Maximum Transaction Amount 5000 Euros',
        youCan: 'You Can:',
        emailConfirmation: 'Email Confirmation',
        mobileNumberVerification: 'Mobile Number Verification',
        verification: 'Verification'
    },
    payment: {
        payment: 'Payment',
        paymentMethod: 'Payment Method',
        byWallet: 'By Wallet',
        byBank: 'By Bank',
        myWalletBalance: 'My Wallet Balance',
        depositToWallet: 'Deposit To Wallet',
        walletPaymentNote: 'By Paying Via Wallet, {amount} Will Be Deducted From Your Wallet.',
        insufficientBalance: 'Insufficient Balance',
        pleaseDepositMore: 'Please deposit more funds to your wallet',
        processing: 'Processing...',
        pay: 'Pay',
        onlineBanking: 'Online Banking',
        visaMastercard: 'Visa/Mastercard',
        paymentByInvoice: 'Payment By Invoice',
        fee: 'Fee',
        totalAmount: 'Total Amount',
        bankPaymentComingSoon: 'Bank Payment Coming Soon',
        useWalletForNow: 'Please use wallet payment for now',
        productSummary: 'Product Summary',
        price: 'Price',
        shippingCost: 'Shipping Cost',
        total: 'Total',
        deliveryDetails: 'Delivery Details',
        deliveryAddress: 'Delivery Address',
        timeLeftToConfirmInvitation: 'Time Left To Confirm Invitation',
        timeLeftToConfirm: 'Time Left To Confirm Invitation',
        shippingPost: 'Shipping/Post',
        shippingDelivery: 'Shipping Delivery',
        deliveryTimeToPost: 'Delivery Time To Post',
        shippingCostQuestion: 'Shipping Cost?',
        buyer: 'Buyer',
        seller: 'Seller',
        me: 'Me',
        continueToPay: 'Continue To Pay',
        paymentSuccessful: 'Payment Was Successful.',
        paymentSuccessMessage: 'By Selecting The Payment Button, {amount} Will Be Deducted From Your Wallet.',
        transactionDetails: 'Transaction Details',
        amount: 'Amount',
        date: 'Date',
        product: 'Product',
        share: 'Share',
        download: 'Download',
        backToTransactions: 'Back to Transactions'
    },
    common: {
        home: 'Home',
        done: 'Done',
        continue: 'Continue',
        edit: 'Edit',
        close: 'Close',
        save: 'Save',
        cancel: 'Cancel',
        version: 'Version',
        pending: 'Pending',
        verified: 'Verified',
        off: 'Off',
        on: 'On',
        or: 'Or With',
        acceptAndActivate: 'Accept And Activate',
        unableToAccessCamera: 'Unable to access camera. Please ensure camera permissions are granted.',
        acceptAndContinue: 'Accept And Continue',
        recording: 'Recording',
        stopRecording: 'Stop Recording',
        record: 'Record',
        yourBrowserDoesNotSupportTheVideoTag: 'Your browser does not support the video tag.',
        acceptAndUpload: 'Accept And Upload',
        upload: 'Upload',
        addNewAddress: 'Add New Address',
        more: 'More',
        address: 'Address',
        ticket: 'Ticket',
        home: 'Home',
        wallet: 'Wallet',
        transaction: 'Transaction',
        chat: 'Chat',
        profile: 'Profile',
        userAgreement: 'User Agreement',
        privacyPolicy: 'Privacy and Policy',
        collapse: 'Collapse',
        cameraInUse: 'Camera is currently in use by another application. Please close other apps that might be using the camera.',
        delete: 'Delete',
        confirm: 'Confirm',
        back: 'Back',
        confirmed: 'Confirmed'
    },
    auth: {
        login: 'Login',
        signup: 'Signup',
        loginWithFacebook: 'Login with Facebook',
        loginWithGoogle: 'Login with Google',
        signupWithFacebook: 'Signup with Facebook',
        signupWithGoogle: 'Signup with Google',
        welcomeBack: 'Hi, Welcome Back! 👋',
        enterEmail: 'Enter Your Email',
        enterPassword: 'Enter Your Password',
        enterFullName: 'Enter Your Full Name',
        rememberMe: 'Remember Me',
        forgotPassword: 'Forgot Password?',
        acceptTerms: 'I Accept Terms Of Use & Privacy Policy',
        verificationLinkSent: 'Verification Link Sent',
        verificationEmailSent: "We've sent a verification link to",
        checkEmailAndClick: 'Please check your email and click the link to complete your registration.',
        didntReceiveEmail: "Didn't receive the email? Try again"
    },
    verification: {
        title: 'Verification',
        description: 'Complete verification to unlock all features',
        methods: {
            passport: 'Passport',
            nationalId: 'National ID',
            drivingLicense: 'Driving License'
        },
        status: {
            notVerified: 'Not Verified',
            pending: 'Pending',
            verified: 'Verified',
            rejected: 'Rejected'
        },
        passport: {
            title: 'Passport Verification',
            welcomeDescription: 'Take a clear photo of your passport. Camera capture with a mobile device will improve photo quality.',
            document: 'Passport',
            selfie: 'Selfie'
        },
        nationalId: {
            title: 'National ID Verification',
            welcomeDescription: 'Take clear photos of both sides of your National ID card. Camera capture with a mobile device will improve photo quality.',
            front: 'Front Side',
            back: 'Back Side',
            selfie: 'Selfie'
        },
        drivingLicense: {
            title: 'Driving License Verification',
            welcomeDescription: 'Take a clear photo of your driving license. Camera capture with a mobile device will improve photo quality.',
            front: 'Front Side',
            back: 'Back Side',
            selfie: 'Selfie'
        },
        submitting: 'Submitting your verification...',
        submissionFailed: 'Verification submission failed. Please try again.',
        waitingConfirmation: {
            title: 'Verification in Progress',
            description: 'Your verification is being processed. This usually takes 24-48 hours. We will notify you once it\'s complete.'
        }
    },
    bank: {
        title: 'Bank',
        addNew: 'Add New Bank Account',
        description: 'Please enter your bank account information',
        name: 'Beneficiary Account Name',
        bank: 'Bank Name',
        iban: 'IBAN',
        swiftCode: 'Swift/Bic Code',
        additionalInfo: 'Additional Information',
        country: 'Country',
        logo: 'Logo'
    },
    wallet: {
        deposit: {
            title: 'Deposit',
            amount: 'Deposit Amount',
            amountDescription: 'Please Enter The Deposit Amount',
            paymentMethod: 'Payment Method',
            fee: 'Fee',
            onlineBanking: 'Online Banking',
            card: 'Visa/Mastercard',
            invoice: 'Payment By Invoice',
            next: 'Next',
            pay: 'Pay',
            totalPay: 'Total Pay'
        },
        withdraw: {
            title: 'Withdraw',
            preWithdrawTitle: 'Pre-Withdraw Report Summary',
            amount: 'Amount',
            amountDescription: 'Enter the amount you want to withdraw',
            requestedAmount: 'Requested Amount',
            bankName: 'Bank Name',
            iban: 'IBAN',
            fullName: 'Full Name',
            fee: 'Fee',
            theAmountYouReceive: 'The Amount You Receive',
            withdrawButton: 'Withdraw',
            enterPin: 'Enter Your PIN',
            bankAccount: 'Bank Account',
            bankAccountDescription: 'Select your bank account',
            addBank: 'Add Bank Account',
            confirmToReceive: 'Confirm to receive',
            yourBalance: 'Your Balance',
            successTitle: 'Successful Withdrawal Request',
            successDescription: 'You Will Receive Between 1 And 3 Business Days.'
        },
        transactions: 'Transactions',
        amount: 'Amount',
        index: {
            title: 'Wallet',
            availableBalance: 'Available Balance',
            allTransactions: 'All Transactions',
            pendingTransactions: 'Pending Transactions',
            completedTransactions: 'Completed Transactions',
            pending: 'Pending',
            filters: 'Filters',
            deposit: 'Deposit',
            withdraw: 'Withdraw',
            noTransactions: 'You don\'t have any transactions yet',
            noPendingTransactions: 'You don\'t have any pending transactions yet',
            noCompletedTransactions: 'You don\'t have any completed transactions yet'
        }
    },
    navigation: {
        home: 'Home',
        wallet: 'Wallet',
        transactions: 'Transactions',
        chat: 'Chat',
        profile: 'Profile'
    },
    chat: {
        title: 'Chat',
        searchPlaceholder: 'Search',
        messagePlaceholder: 'Type your message...',
        buyer: 'Buyer',
        seller: 'Seller',
        status: {
            completed: 'Completed',
            canceled: 'Canceled',
            pending: 'Pending'
        },
        filter: 'Filter',
        messages: {
            paymentRequest: 'Hi {name}! Please Pay The Amount S...',
            transactionConfirmed: 'I Have Confirmed The Transacti...'
        },
        product: {
            title: 'Product',
            price: 'Price'
        },
        steps: {
            confirmation: 'Confirmation',
            buyerPayment: 'Buyer Payment',
            sellerSend: 'Seller Send',
            buyerReceive: 'Buyer Receive',
            completed: 'Completed',
            confirmed: 'Confirmed',
            waitingConfirmation: 'Waiting Confirmation',
            waitingForYourPayment: 'Waiting For Your Payment',
            buyerAndSellerMustConfirmTransactionBy: 'Buyer and seller must confirm the transaction by',
            buyerMustPayBy: 'Buyer must pay the transaction by',
            pay: 'Pay',
            sellerMustSendBy: 'Seller must send the product by',
            markAsSent: 'Mark as Sent',
            confirmDeliveryReceived: 'Please confirm that you have received the product safely.'
        },
        popups: {
            confirmation: {
                title: 'Do you accept the transaction?',
                message: 'You Have Until {time} To Confirm The Transaction. Otherwise, The Transaction Will Be Automatically Canceled After The Specified Time.',
                confirm: 'Accept',
                refuse: 'Refuse'
            },
            address: {
                title: 'Select Delivery Address',
                message: 'Please select the address where you want to receive the product.',
                confirm: 'Confirm',
                refuse: 'Cancel',
                addNew: 'Add New Address'
            },
            payment: {
                title: 'Payment Confirmation',
                message: 'You Have Until {time} To Pay ${price}. Otherwise, The Transaction Will Be Automatically Canceled After The Specified Time.',
                pay: 'Pay Now',
                refuse: 'Cancel'
            },
            shipping: {
                title: 'Shipping Information',
                message: 'Please Wait For {sellerName} To Send The Product. The Seller Has Until {time} To Send The Package.',
                close: 'Close'
            },
            shippingReceipt: {
                title: 'Shipping Receipt',
                trackingCode: 'Tracking Code',
                viewReceipt: 'View Receipt',
                description: 'The Product Was Delivered To The Post Office As Shown In The Image Below.'
            },
            deliveryConfirmation: {
                title: 'Delivery Confirmation',
                message: 'Have You Received The Product Safely?',
                confirm: 'Yes, I Received It',
                reportProblem: 'Report Problem',
                uploadFile: 'Upload File'
            }
        },
        tooltips: {
            report: 'Report Problem',
            chatWith: 'Chat With ',
            edit: 'Edit Transaction',
            close: 'Close Transaction'
        },
    },
    support: {
        title: 'Support',
        security: 'Security',
        create_ticket: 'Create New Ticket',
        status: {
            pending: 'Pending',
            completed: 'Completed',
            closed: 'Closed'
        }
    },
    dashboard: {
        title: 'Home',
        transactions: {
            title: 'Transactions',
            noTransactions: 'You have no transactions yet',
            seeDetails: 'See Details',
            successful: 'Successful',
            pending: 'Pending',
            canceled: 'Canceled',
            createNew: 'Create New Transaction'
        },
        wallet: {
            title: 'My Wallet',
            balance: 'Balance'
        },
        history: {
            title: 'Transaction History',
            seeDetails: 'See Details',
            requestTo: 'Request To',
            transactionId: 'ID',
            product: 'Product',
            category: 'Category',
            stepDetails: 'Step details will go here...',
            buy: 'Buy',
            sell: 'Sell',
            status: {
                successful: 'Successful'
            },
            steps: {
                confirmation: 'Confirmation',
                buyerPayment: 'Buyer Payment',
                sellerSend: 'Seller Send',
                buyerReceived: 'Buyer Received'
            }
        }
    },
    transaction: {
        title: 'Transactions',
        newTransaction: 'New Transaction',
        requestTo: 'Request To',
        details: 'Transaction Details',
        id: 'Transaction ID',
        recent_transactions: 'People you had transaction with recently.',
        addBuyerModal: {
            title: 'Add Buyer',
            subtitle: 'Please Specify The User You Want To Add.'
        },
        deliveryAddressPopup: {
            newAddress: 'New Address',
            savedAddress: 'Saved Address'
        },
        tabs: {
            product: 'Product',
            parties: 'Parties',
            delivery: 'Delivery'
        },
        status: {
            waitingPayment: 'Waiting For Your Payment',
            successful: 'Successful',
            canceled: 'Canceled',
            pendingJoin: 'Waiting For You To Join',
            pending_join: 'Waiting For You To Join',
            shipped: 'Shipped',
            delivered: 'Delivered',
            expired: 'Expired',
            dispute: 'Dispute',
            refunded: 'Refunded'
        },
        productInfo: 'Product Information',
        productName: 'Product Name',
        category: 'Category',
        productLink: 'Product Link',
        description: 'Description',
        parties: 'Parties',
        role: {
            buyer: 'Buyer',
            seller: 'Seller'
        },
        waitingForYou: 'Waiting For You',
        joinToComplete: 'Join to complete the transaction',
        deliveryInfo: 'Delivery Information',
        deliveryAddress: 'Delivery Address',
        shippingProvider: 'Shipping Provider',
        shippingPayer: 'Shipping Payer',
        buyerPays: 'Buyer pays for shipping',
        sellerPays: 'Seller pays for shipping',
        timeToPost: 'Time to Post',
        timeToConfirm: 'Time to Confirm',
        paymentInfo: 'Payment Information',
        productPrice: 'Product Price',
        shippingCost: 'Shipping Cost',
        platformFee: 'Platform Fee',
        total: 'Total',
        createdAt: 'Created At',
        joinTransaction: 'Join To Transaction',
        joinConfirmation: 'Join Transaction Confirmation',
        search: 'Search transactions...',
        filter: 'Filter transactions',
        create: {
            title: 'Create Transaction',
            product: {
                category: 'Category',
                categoryDescription: 'Select product category',
                title: 'Product Title',
                titleDescription: 'Enter product name',
                link: 'Product Link',
                linkDescription: 'Optional product URL',
                price: 'Price',
                priceDescription: 'Enter product price',
                condition: 'Condition',
                new: 'New',
                used: 'Used'
            },
            parties: {
                myRole: 'My Role',
                buyer: 'Buyer',
                seller: 'Seller',
                addBuyer: 'Add Buyer',
                addSeller: 'Add Seller',
                selectParty: 'Select {role} for this transaction',
                publicAccess: 'Public Access',
                forPublicJoining: 'Allow anyone to join this transaction'
            },
            delivery: {
                deliveryAddress: 'Delivery Address',
                deliveryAddressDescription: 'Select delivery address',
                shipping: 'Shipping',
                shippingDescription: 'Select shipping provider',
                timeToConfirm: 'Time to Confirm',
                timeToConfirmDescription: 'Time limit for confirmation',
                descriptionAndFile: 'Description & Files',
                descriptionAndFileDescription: 'Add optional description and files',
                descriptionAdded: 'Description added'
            },
            next: 'Next',
                         previous: 'Previous',
             create: 'Create Transaction'
         },
        joinConfirmationText: 'By joining this transaction, you agree to the terms and conditions. Once you join, you will be able to chat with the other party and proceed with the transaction.',
        confirm: 'Confirm',
        cancel: 'Cancel',
        filter: 'Filter',
        search: 'Search transactions...',
        create: {
            title: 'Create New Transaction',
            product: {
                title: 'Title',
                titleDescription: 'Please Specify The Product Title.',
                category: 'Category',
                categoryDescription: 'Please Specify The Product Category Type.',
                condition: 'Type',
                new: 'New',
                used: 'Used',
                link: 'Product Link',
                linkDescription: 'Please Specify The Product Link.',
                price: 'Price',
                priceDescription: 'Please Specify The Product Price.'
            },
            parties: {
                myRole: 'My Role',
                buyer: 'Buyer',
                seller: 'Seller',
                addBuyer: 'Add Buyer',
                addSeller: 'Add Seller',
                selectParty: 'Please select a {role} for transaction',
                publicAccess: 'Public Access Transaction',
                forPublicJoining: 'For Public Joining'
            },
            delivery: {
                deliveryAddress: 'Delivery Address',
                deliveryAddressDescription: 'Please Specify The Delivery Address.',
                shipping: 'Shipping/Post',
                shippingDescription: 'Please Specify The Shipping Provider.',
                timeToConfirm: 'Time Left To Confirm Invitation',
                timeToConfirmDescription: 'Please Specify The Time Left To Confirm.',
                descriptionAndFile: 'Description & File',
                descriptionAndFileDescription: 'Please Add Description & Files.',
                descriptionAdded: 'Description Added'
            },
            next: 'Next',
            previous: 'Previous',
            create: 'Create',
            success: {
                title: 'Transaction Created Successfully',
                description: 'Your transaction has been created successfully. {buyerName} has {timeToConfirm} to confirm the invitation.',
                viewTransaction: 'View Transaction',
                backToHome: 'Back to Home'
            },
            error: 'An error occurred while creating the transaction'
        }
    },
    update: {
        title: 'Update Available',
        message: 'A new version is available. Update now for the latest features.',
        later: 'Later',
        update_now: 'Update Now'
    },
    landing: {
        navigation: {
            logo: "SafePocket",
            home: "Home",
            transactionRoadmap: "Transaction Roadmap",
            features: "Features",
            faq: "FAQ",
            contactUs: "Contact Us",
            signUp: "Sign Up",
            signIn: "Sign In"
        },
        hero: {
            im: 'I\'m',
            title1: "Never Buy Or Sell Online ",
            title2: "Without Using SafePocket",
            sellerOption: "Seller",
            buyerOption: "Buyer",
            goodsPlaceholder: "Goods Name",
            pricePlaceholder: "For €",
            createTransaction: "Create Transaction"
        },
        transactionPath: {
            title: "A transparent and secure path for buying and selling transactions",
            description: "Escrow.Com Is The World's Most Secure Payment Method From A Counterparty Risk Perspective - Safeguarding Both Buyer And Seller, All Funds Transacted Using Escrow Are Kept In Trust.",
            getStarted: "Get Started Now"
        },
        paymentMethods: {
            title: "Various and secure payment methods",
            description: "Either the buyer or the seller can create the transaction. Either the buyer or the seller can create the transaction.Either the buyer or the seller can create the transaction.",
            visaTitle: "Visa/Mastercard",
            visaDescription: "The seller must ship the order after payment.",
            invoiceTitle: "Payment By Invoice",
            invoiceDescription: "The seller must ship the order after payment.",
            bankingTitle: "Online Banking",
            bankingDescription: "The seller must ship the order after payment."
        },
        features: {
            chat: "chat",
            chatDescription: "The seller must ship the order after payment. The seller must ship the order after payment. The seller must ship the order after payment.",
            wallet: "wallet",
            availableFunds: "Available Funds",
            walletWithdraw: "Withdraw",
            walletDeposit: "Deposit",
            walletDescription: "The seller must ship the order after payment. The seller must ship the order after payment. The seller must ship the order after payment.",
            featuresTitle: "features",
            featuresDescription: "Either the buyer or the seller can create the transaction. Either the buyer or the seller can create the transaction.Either the buyer or the seller can create the transaction."
        },
        faq: {
            lowFeesTitle: "Low transaction Fees",
            lowFeesDescription: "Either The Buyer Or The Seller Can Create The Transaction. Either The Buyer Or The Seller Can Create The Transaction.Either The Buyer Or The Seller Can Create The Transaction.Either The Buyer Or The Seller Can Create The Transaction.",
            title: "Frequently Asked Questions",
            subtitle: "Questions that most users may have"
        },
        contact: {
            phone: "+98216624754",
            email: "info@safepocket.com",
            formEmailPlaceholder: "Email Address*",
            formMessagePlaceholder: "Text Message*",
            sendButton: "SEND",
            contactTitle: "Contact us",
            contactDescription: "You can use the following methods to contact us. Share your comments and suggestions with us"
        },
        footer: {
            safe: "SAFE",
            pocket: "POCKET",
            tagline: "HAVE A SAFE TRANSACTION",
            newsletter: "NEWSLETTER",
            newsletterSubtext: "NO SPAM. NO JUNK. NO JOKE.",
            newsletterPlaceholder: "Email Address*",
            subscribe: "SUBSCRIBE",
            support: "SUPPORT",
            terms: "TERMS & CONDITIONS",
            about: "ABOUT US",
            poweredBy: "POWERED BY SAFEPOCKET TEAM"
        },
        chatSamples: {
            user1Message: "Hi Arash! Please Confirm The Transaction.",
            user2Message: "Hi David! Okay, I'll Confirm Now."
        }
    },
};
