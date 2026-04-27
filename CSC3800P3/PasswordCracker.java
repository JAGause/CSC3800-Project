for (String password : commonPasswords) {
    String saltedPasswordHash = sha1(password + salt);

    if (hPW1.equals(saltedPasswordHash)) {
        System.out.println("The password is " + password);
        break;
    }
}