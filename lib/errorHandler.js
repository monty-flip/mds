function errorHandler(error) {
    console.error('Klaida: ', error.toString());
    this.emit('end');
}

export default errorHandler;