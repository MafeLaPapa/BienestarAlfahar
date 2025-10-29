<style>
body{
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

.container__grid{
    grid-template: 150px 1fr / 300px 1fr;
    display: grid;
}

/*Header*/

.header{
    width: 100%;
    height: 150px;
    background-color: rgba(20, 34, 111);
    box-shadow: 0px 1px 25px rgba(0, 0, 0, .6);
    display: flex;
    position: relative;
    z-index: 10;
    grid-row: 1 / 2;
    grid-column: 1 / 3;
}

.container1__header{
    display: flex;
    width: 100%;
    justify-content: space-between;
    position: relative;
    height: 100%;
}

.container2__header{
    height: 100%;
    display: flex;
    position: relative;
    align-items: center;
}

.container3__header{
    padding-right: 50px;
    align-items: center;
    display: flex;
    height: 100%;
}

.img__header img{
    height: 110px;
    width: 180px;
    object-fit: cover;
    margin: 20px;
}

.title__header h2{
    color: rgba(255, 255, 255);
}

/*Barra de navegacion (nav)*/

.nav{
    width: 300px;
    grid-row: 2 / 3;
    grid-column: 1 / 2;
}

.form__out button{
    appearance: none;
    border: none;
    background: rgba(0, 0, 0, .0);
    width: 100%;
    text-align: left;
    cursor: pointer;
}

.link__nav{
    color: rgba(255, 255, 255);
    display: block;
    padding: 12px 0;
    text-decoration: none;
}

.link__nav--inside{
    border-radius: 6px;
    padding-left: 20px;
}

.link__nav--inside:hover{
    background-color: rgb(17, 30, 98);
    border-radius: 5px;
}

.list__nav{
    width: 100%;
    height: 100vh;
    display: flex;
    flex-direction: column;
    text-align: left;
    background-color: rgba(20, 34, 111);
    padding: 0;
    margin: 0;
}

.list__item__nav{
    list-style: none;
    width: 100%;
    overflow: hidden;
    position: relative;
    top: 30px;
}

.list__item__nav--click{
    cursor: pointer;
}

.list__btn__nav{
    display: flex;
    align-items: center;
    gap: 1em;
    width: 70%;
    margin: 0 auto;
}

.arrow .list__arrow{
    transform: rotate(90deg);
}

.list__arrow{
    margin-left: auto;
    transition: transform .3s;
}

.list__show{
    width: 80%;
    margin-left: auto;
    border-left: 2px solid rgba(255, 255, 255);
    list-style: none;
    transition: height .4s;
    height: 0;
}

/*Contenedor principal*/

.container__white{
    grid-row: 2 / 3;
    grid-column: 2 / 3;
    width: 100%;
    height: 100vh;
}

.container__gray{
    width: 90%;
    display: flex;
    background-color: rgba(217, 217, 217);
    flex-direction: column;
    margin: 70px;
    border-radius: 10px;
    height: 85%;
    overflow: auto;
}

.container__blue{
    width: 90%;
    display: flex;
    background-color: rgba(20, 34, 111);
    flex-direction: column;
    margin: 70px;
    border-radius: 10px;
    height: 85%;
    overflow: auto;
}

.container__white2{
    grid-row: 2 / 3;
    grid-column: 1 / 3;
    width: 100%;
    height: 100vh;
}

.menu {
    overflow: hidden;
    transition: height 0.3s ease;
    height: 0;
}

.error {
    width: 100%;
    border: 1px solid rgba(224, 99, 14);
    border-radius: 3px;
    height: 25px;
    background-color: rgba(224, 99, 14, .7);
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255, 255, 255);
    margin: 0;
    box-sizing: border-box;
}

.success{
    width: 100%;
    border: 1px solid rgba(20, 34, 111);
    border-radius: 3px;
    height: 50px;
    background-color: rgba(20, 34, 111, .7);
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255, 255, 255);
    margin: 0;
    box-sizing: border-box;
    position: relative;
}

.error__message{
    width: 100%;
    border: 1px solid rgba(224, 99, 14);
    border-radius: 3px;
    height: 50px;
    background-color: rgba(224, 99, 14, .7);
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255, 255, 255);
    margin: 0;
    box-sizing: border-box;
    position: relative;
}

</style>