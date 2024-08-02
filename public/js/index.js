function abrirModal(url, data = null, type = 'GET', id = 0, sendToken = 'no', idsecc = 0, idsect = 0, idopcion = 0, ocultar = 0) {
    LoadingAlert();
    var token = $('input[name=_token]').val();
    const _data = {
        _token: token,
        _iddepende: id,
        _seccion: idsecc,
        _sector: idsect,
        _opcion: idopcion
    };

    $.ajax({
        url: url,
        type: type,
        data: sendToken == 'si' ? _data : data,
        success: function(response) {
            if (ocultar == 1) {
                $('#modal-used').modal('hide');
                location.reload();
            } else {
                $('#modal-content').html(response);
                $('#modal-used').modal('show');
            }
            Alerts.close();
        },
        error: function(error) {
            var errors = error.responseJSON.errors;
            $.each(errors, function(key, val) {
                $.each(val, function(key, mensaje) {
                    ShowAlert('Error', 'Ocurrio un error al procesar la solicitud.' + mensaje, 'error');
                });
                return false;
            })
        }
    });
}

// ----------------------------------------------------------------------

$("body").on("click", ".page-link", function(event) {
    let url = $(this).attr('href');
    if (url.includes('page')) {
        event.preventDefault();
        MakeRequestData(url, $(this).closest('.contentPager').attr('link'), true);
    }
});


$("body").on("click", ".page-link", function(event) {
    let url = $(this).attr('href');
    if (url.includes('page')) {
        event.preventDefault();
        MakeRequestData(url, $(this).closest('.contentPagerProgramacion').attr('link'), true);
    }
});


function Buscador(ruta, itemReplace, item, keyCode) {
    if(keyCode != 13) return;

    let url;
    url = $(item).val() != '' ? `${ruta}/` + $(item).val() :  ruta;
    MakeRequestData(url , itemReplace, true);
}


function BuscadorGeneral(ruta, itemReplace, item, keyCode) {
    if(keyCode != 13) return;

    let url;
    url = $(item).val() != '' ? `${ruta}/` + $(item).val() :  ruta;
    MakeRequestDataMejorado(url , itemReplace, true);

}


function buscadorProgramacion(ruta, itemReplace, item, keyCode) {
    if(keyCode != 13) return;

    let url;
    url = $(item).val() != '' ? `${ruta}/` +'0'+'/0'+'/0'+'/0/'+$(item).val() :  ruta;
    MakeRequestData(url , itemReplace, true);
}

function MakeRequestDataMejorado(Url, ItemReplace, ShowLoad = false, ModalName = '', type = 'GET',
    accion = 2, IdForm = '', ShowResult = false, closeModal = false, params = [], Metodo = SetDataResult) {

    if (params.length > 0 && params[0].includes('NeedAsk/#')) {
        let info = params[0].split('/');
        params.shift();
        AlertConfirmacion(info[1])
            .then(response => {
                if (response) {
                    MakeRequestData(Url, ItemReplace, ShowLoad, ModalName, type, accion,
                        IdForm, ShowResult, closeModal, params, Metodo);
                }
            });
    } else {

        if (IdForm.includes('##')) {
            IdForm = IdForm.replace('##', '#');
        } else if (ValidarForm(IdForm)) { return; }

        let DataSend = getDataRequest(IdForm, params);
        if (ShowLoad) {} //LoadingAlert();

        let confi = {
            type: type,
            url: Url,
            cache: false,
            data: (type == 'POST' ? DataSend : null),
            timeout: 800000,
            async: true,
            success: function(response) {
                console.log(response);
                if (ModalName) $(ModalName).modal('show');
                Metodo(ItemReplace, accion, response);
               // Alerts.close();

                if (ShowResult) ShowAlert('Exito', 'El proceso se ha realizado correctamente', 'success', false);
                if ($(ModalName).is(':visible') && closeModal) $(ModalName).modal('hide');

                if (IdForm && !IdForm.includes('##')) {
                    $(IdForm)[0].reset();
                }
            },
            error: function(error) { ErrorRequest(error); }
        }

        if (IdForm != '') {
            confi['processData'] = false;
            confi['contentType'] = false;
        }

        $.ajax(confi);
    }
}





function MakeRequestData(Url, ItemReplace, ShowLoad = false, ModalName = '', type = 'GET',
    accion = 2, IdForm = '', ShowResult = false, closeModal = false, params = [], Metodo = SetDataResult) {

    if (params.length > 0 && params[0].includes('NeedAsk/#')) {
        let info = params[0].split('/');
        params.shift();
        AlertConfirmacion(info[1])
            .then(response => {
                if (response) {
                    MakeRequestData(Url, ItemReplace, ShowLoad, ModalName, type, accion,
                        IdForm, ShowResult, closeModal, params, Metodo);
                }
            });
    } else {

        if (IdForm.includes('##')) {
            IdForm = IdForm.replace('##', '#');
        } else if (ValidarForm(IdForm)) { return; }

        let DataSend = getDataRequest(IdForm, params);
        if (ShowLoad) LoadingAlert();

        let confi = {
            type: type,
            url: Url,
            cache: false,
            data: (type == 'POST' ? DataSend : null),
            timeout: 800000,
            async: true,
            success: function(response) {
                console.log(response);
                if (ModalName) $(ModalName).modal('show');
                Metodo(ItemReplace, accion, response);
                Alerts.close();

                if (ShowResult) ShowAlert('Exito', 'El proceso se ha realizado correctamente', 'success', false);
                if ($(ModalName).is(':visible') && closeModal) $(ModalName).modal('hide');

                if (IdForm && !IdForm.includes('##')) {
                    $(IdForm)[0].reset();
                }
            },
            error: function(error) { ErrorRequest(error); }
        }

        if (IdForm != '') {
            confi['processData'] = false;
            confi['contentType'] = false;
        }

        $.ajax(confi);
    }
}


function ShowAlert(Titulo, Mensaje, Icono, showButton = true) {
    Alerts.fire({
        title: Titulo,
        text: Mensaje,
        icon: Icono,
        confirmButtonColor: '#293643',
        showConfirmButton: true,
        allowOutsideClick: false,
        toast: true,
        confirmButtonText: 'Aceptar'
    });

}

function getDataRequest(IdForm, Datos) {

    if (IdForm) {
        var Form = $(IdForm)[0];
        return new FormData(Form);
    }

    let DataSend = { '_token': $('input[name=_token]').val() };

    for (var i = 0; i < Datos.length; i++) {
        let clave = Datos[i].split('/');
        DataSend[clave[0]] = clave[1];
    }

    return DataSend;
}


function SetDataResult(ItemReplace, accion, response) {
    switch (accion) {
        case 0:
            $(ItemReplace).append(response);
            break;
        case 1:
            location.reload();
            break;
        case 2:
            $(ItemReplace).html(response);
            break;
        case 3:
            $(ItemReplace).replaceWith(response);
            break;
        case 4:
            window.location.replace(response);
            break;
        case 6:
            $(ItemReplace).prepend(response);
            break;
        case 7:
            window.location.href = response;
            return;
        case 8:
            ShowAlert('Exito', response, 'success', false);
            return;
    }
}

function ErrorRequest(response) {
    Alerts.close();
    try {
        let r = jQuery.parseJSON(response.responseText);
        if (r.includes('^')) {
            ShowAlert('Error', r.replace('^', ''), 'error');
        } else if (r.includes('/Sesion')) {
            location.reload();
        } else {
            ShowAlert('Error', 'Ocurrio un error al procesar la solicitud.', 'error');
        }
    } catch (ex) {
        ShowAlert('Error', 'Ocurrio un error al procesar la solicitud.', 'error');
    }
}






//--------------------------------------------------------------------------------




function gurdar_data(ocultar = 0, itemAlert = '') {
    if (ValidarForm("#form_data")) { return; }

    if (itemAlert != '') {
        AlertConfirmacion(itemAlert)
            .then(response => {
                if (response) {
                    save_data(ocultar);
                }
            });
    } else {
        save_data(ocultar);
    }
}

function save_data(ocultar) {

    var url = $("#form_data").attr("action");
    var formulario = $("#form_data");
    var metodo = $("#form_data").attr("method");
    if (ocultar == 1) {
        abrirModal(url, formulario.serialize(), metodo, 0, 'no', 0, 0, 0, 1);
    } else {
        abrirModal(url, formulario.serialize(), metodo);
    }
}

function setDataTab(url, div = "") {
    LoadingAlert();
    $.ajax({
        url: url,
        type: 'GET',
        success: function(response) {
            $('#' + div).html(response);
            Alerts.close();
        },
        error: function(error) {
            Alerts.close();
            var errors = error.responseJSON.errors;
            $('#' + div).html("<h4 class='text-muted text-center mt-3'>No se encontraron registros</h4>");
            $.each(errors, function(key, val) {
                $.each(val, function(key, mensaje) {
                    app.notificacion('error', 'Ha ocurrido un error.' + mensaje);
                });
                return false;
            })
        }
    });
}

function update_header(idForm, ...labels) {

    var data = $("#" + idForm).serialize();
    var url = $("#" + idForm).attr("action");
    var metodo = $("#" + idForm).attr("method");

    $.ajax({
        url: url,
        type: metodo,
        data: data,
        success: function(response) {

            for (let i = 0; i < labels.length; i++) {

                let element = labels[i];
                $("#" + element).html(Object.values(response.data)[i]);
            }
        },
        error: function(error) {
            var errors = error.responseJSON.errors;
            $.each(errors, function(key, val) {
                $.each(val, function(key, mensaje) {
                    app.notificacion('error', 'Ha ocurrido un error.' + mensaje);
                });
                return false;
            })
        }
    });
}

function updateEncabezado(idForm, ...labels) {

    if (ValidarForm("#" + idForm)) { return; }

    if (labels.length > 0 && labels[0].includes('NeedAsk/#')) {
        let info = labels[0].split('/');
        AlertConfirmacion(info[1])
            .then(response => {
                labels.shift();
                if (response) {
                    update_header(idForm, ...labels);
                }
            });
    } else {
        update_header(idForm, ...labels);
    }
}

function updateEncabezadoWithFile(idForm, ...labels) {

    if (ValidarForm("#" + idForm)) { return; }
    var url = $("#" + idForm).attr("action");
    var metodo = $("#" + idForm).attr("method");
    let formulario = $("#" + idForm)[0];
    let formSend = new FormData(formulario);

    $.ajax({
        url: url,
        type: metodo,
        data: formSend,
        processData: false,
        contentType: false,
        success: function(response) {

            switch (response.tab) {

                case "Resolucion":
                    for (let i = 0; i < labels.length; i++) {
                        let element = labels[i];
                        if (i == 3 || i == 4) {
                            $("#" + element).attr("href", Object.values(response.data)[i]);
                        } else {
                            $("#" + element).html(Object.values(response.data)[i]);
                        }
                    }
                    break;

                case "Solicitud Fianza":
                    for (let i = 0; i < labels.length; i++) {
                        let element = labels[i];
                        if (i == 7) {
                            $("#" + element).attr("href", Object.values(response.data)[i]);
                        } else {
                            if (i == 2) {
                                if (Object.values(response.data)[(i + 1)] == 0) {
                                    $("#" + element).html("<span class='badge bg-light text-dark'>No aprobado </span>");
                                } else {
                                    $("#" + element).html("<span class='badge bg-info'>Aprobado</span>");
                                }
                            } else {
                                $("#" + element).html(Object.values(response.data)[i]);
                            }
                        }
                    }

                    break;

                default:
                    break;
            }

        },
        error: function(error) {
            var errors = error.responseJSON.errors;
            $.each(errors, function(key, val) {
                $.each(val, function(key, mensaje) {
                    app.notificacion('error', 'Ha ocurrido un error.' + mensaje);
                });
                return false;
            })
        }
    });
}

function printHTML() {
    if (window.print) {
        window.print();
    }
}

var arrayLabels = new Array();
//primero recibe todos los labels,
//luego vienen los valores de para generar la data del ajax

function openModal(url, type, form = '1/1', ...parameters) {
    LoadingAlert();
    parameters.push(form);

    let _data = GetDataSend(parameters);
    if (form != '' && !form.includes('/')) {
        if (ValidarForm("#" + form)) { return; }
        _data = $("#" + form).serialize();
    }


    $.ajax({
        url: url,
        type: type,
        data: (type == 'GET' ? null : _data),
        success: function(response) {
            try {
                Alerts.close();
                if (response.includes('div')) {
                    $('#modal-content').html(response);
                    $('#modal-used').modal('show');
                }
            } catch (Exception) {

                console.log(response);
                console.table(arrayLabels);

                if (response.hasOwnProperty("contenido")) {
                    switch (response.contenido) {
                        case "Resolucion":
                            $("#" + arrayLabels[0]).html(Object.values(response.data)[0]);
                            $("#" + arrayLabels[1]).html(Object.values(response.data)[1]);
                            $("#" + arrayLabels[2]).html(Object.values(response.data)[2]);
                            break;
                        case "CambioNombreProyecto":

                            $("#" + arrayLabels[0]).html(Object.values(response.data)[0]);
                            $("#" + arrayLabels[1]).html(Object.values(response.data)[0]);
                            $("#" + arrayLabels[2]).append(Object.values(response.data)[1]);

                            break;
                        case "CambioEntidadProyecto":
                            location.reload();
                            break;

                        case "EditarHelpDesk":
                            $("#" + arrayLabels[0]).html(Object.values(response.data)[0]);
                            $("#" + arrayLabels[1]).html(Object.values(response.data)[1]);
                            $("#" + arrayLabels[2]).html(Object.values(response.data)[2]);
                            break;

                        default:
                            break;
                    }
                } else {
                    $('#modal-content').html(response);
                    $('#modal-used').modal('show');
                }

                Alerts.close();
            }
        },
        error: function(error) {
            let r = jQuery.parseJSON(error.responseText);

            try{

                if (r.message.includes('^')) {
                    ShowAlert('Error', r.message.replace('^', ''), 'error');
                } else {

                    Alerts.close();
                    var errors = error.responseJSON.errors;
                    $.each(errors, function(key, val) {
                        $.each(val, function(key, mensaje) {
                            ShowAlert('Error', 'Ocurrio un error al procesar la solicitud.' + mensaje, 'error');
                        });
                        return false;
                    })

                }
            }catch(ex){ Alerts.close(); }

        }
    });
}


function openModalVarios(url, type) {
    LoadingAlert();
    $.ajax({
        url: url,
        type: type,
        success: function(response) {
            try {
                Alerts.close();
                if (response.includes('div')) {
                    $('#bigmodal-content').html(response);
                    $('#bigmodal-used').modal('show');
                }
            } catch (Exception) {
                console.log(response);
                Alerts.close();
            }
        },
        error: function(error) {
            let r = jQuery.parseJSON(error.responseText);

            try{

                if (r.message.includes('^')) {
                    ShowAlert('Error', r.message.replace('^', ''), 'error');
                } else {

                    Alerts.close();
                    var errors = error.responseJSON.errors;
                    $.each(errors, function(key, val) {
                        $.each(val, function(key, mensaje) {
                            ShowAlert('Error', 'Ocurrio un error al procesar la solicitud.' + mensaje, 'error');
                        });
                        return false;
                    })

                }
            }catch(ex){ Alerts.close(); }

        }
    });
}

function saveDataResultView(url, type, nombreForm, divSetData, tipoReplace = 1, $closeModal = true) {
    LoadingAlert();
    var token = $('input[name=_token]').val();
    var _data = {
        _token: token,
    };

    if (ValidarForm("#" + nombreForm)) { return; }
    _data = $("#" + nombreForm).serialize();

    $.ajax({
        url: url,
        type: type,
        data: _data,
        success: function(response) {

            if ($('#modal-principal').is(':visible') && $closeModal) {
                $('#modal-principal').modal('hide');
            }

            switch (tipoReplace) {
                case 0:
                    $("#" + divSetData).html(response);
                    break;
                case 1:
                    $("#" + divSetData).append(response);
                    break;
                case 2:
                    $("#" + divSetData).replaceWith(response);
                    break;
                case 3:
                    ShowAlert('Exito', response, 'success', false);
                    return;
                case 4:
                    location.reload();
                    break;
            }

            Alerts.close();
        },
        error: function(error) {
            let r = jQuery.parseJSON(error.responseText);
            if (r.message.includes('^')) {
                app.notificacion('error', r.message.replace('^', ''));
            } else {

                Alerts.close();
                var errors = error.responseJSON.errors;
                $.each(errors, function(key, val) {
                    $.each(val, function(key, mensaje) {
                        app.notificacion('error', 'Ha ocurrido un error.' + mensaje);
                    });
                    return false;
                })

            }
        }
    });
}

function validarRangoFechas(fInicio, fFin) {

    let fechaInicio = $("#" + fInicio).val();
    $("#" + fFin).attr({ "min": fechaInicio.format('Y-m-d') })

}


function saveDocument(url, nombrediv, nameForm, tipoItem, ...inputs) {
    if (ValidarForm("#" + nameForm)) { return; }
    if (inputs.length > 0 && inputs[0].includes('NeedAsk/#')) {
        let info = inputs[0].split('/');
        inputs.shift();
        AlertConfirmacion(info[1])
            .then(response => {
                if (response) {
                    saveDoc(url, nombrediv, nameForm, tipoItem, ...inputs);
                }
            });
    } else {
        saveDoc(url, nombrediv, nameForm, tipoItem, ...inputs);
    }

}

function saveDoc(url, nombrediv, nameForm, tipoItem, ...inputs) {

    LoadingAlert();
    let formulario = $("#" + nameForm)[0];
    let formSend = new FormData(formulario);

    $.ajax({
        url: url,
        type: 'POST',
        data: formSend,
        processData: false,
        contentType: false,
        success: function(response) {

            switch (tipoItem) {
                case 0:
                    $('#' + nombrediv).html(response);
                    break;
                case 1:
                    $('#' + nombrediv).append(response);
                    break;
            }

            if ($('#modal-principal').is(':visible')) {
                $('#modal-principal').modal('hide');
            } else {
                $("#" + nameForm)[0].reset();
                for (let i = 0; i < inputs.length; i++) {
                    let etiqueta = inputs[i].split("/");
                    if (etiqueta[1] == "textarea") {
                        $("#" + etiqueta[0]).val("");
                    }
                    if (etiqueta[1] == "input") {
                        $("#" + etiqueta[0]).val("");
                    }
                }
            }

            Alerts.close();
        },
        error: function(error) {
            Alerts.close();
            var errors = error.responseJSON.errors;
            $.each(errors, function(key, val) {
                $.each(val, function(key, mensaje) {
                    app.notificacion('error', 'Ha ocurrido un error.' + mensaje);
                });
                return false;
            })
        }
    });
}

function filterSelectorToEachAnother(url, selectOrigen, selectDestino) {
    var idGrupo = $('#' + selectOrigen).val();

    $.ajax({
        url: url + '/' + idGrupo,
        type: 'GET',
        dataType: "json",
        success: function(response) {

            $("#" + selectDestino + " option").each(function() {
                $(this).remove();
            });

            $.each(response, function(index, value) {
                $('#' + selectDestino).append("<option value=" + value.TECN_ID + "> " + value.TECN_ALIAS + " </option>");
            });
        },
        error: function(error) {
            var errors = error.responseJSON.errors;
            $.each(errors, function(key, val) {
                $.each(val, function(key, mensaje) {
                    app.notificacion('error', 'Ha ocurrido un error.' + mensaje);
                });
                return false;
            })
        }
    });

}


function filterSelectorProyectos(url, selectOrigen, selectDestino) {
    var idTecnico = $('#' + selectOrigen).val();
    console.log(idTecnico);

    $.ajax({
        url: url + '/' + idTecnico,
        type: 'GET',
        dataType: "json",
        success: function(response) {

            $("#" + selectDestino + " option").each(function() {
                $(this).remove();
            });

            $.each(response, function(index, value) {
                console.log(response);
                $('#' + selectDestino).append("<option value=" + value.PROY_ID + ">"  +value.PROY_INICIALIDENTIFICADOR+value.PROY_IDENTIFICADOR+"-"+value.PROY_ANIOIDENTIFICADOR+" ==> "+value.PROY_NOMBRE + " </option>");
            });
        },
        error: function(error) {
            var errors = error.responseJSON.errors;
            $.each(errors, function(key, val) {
                $.each(val, function(key, mensaje) {
                    app.notificacion('error', 'Ha ocurrido un error.' + mensaje);
                });
                return false;
            })
        }
    });

}

function filterSelectorToEachAnotherType(url, selectOrigen, selectId, selectDestino) {
    var idCategoria = $('#' + selectOrigen).val();
    var idActividad = $('#' + selectId).val();

    $.ajax({
        url: url + '/' + idCategoria + '/' + idActividad,
        type: 'GET',
        dataType: "json",
        success: function(response) {

            $("#" + selectDestino + " option").each(function() {
                $(this).remove();
            });

            $.each(response, function(index, value) {
                $('#' + selectDestino).append("<option value=" + value.TIPD_ID + "> " + value.TIPD_NOMBRE + " </option>");
            });
        },
        error: function(error) {
            var errors = error.responseJSON.errors;
            $.each(errors, function(key, val) {
                $.each(val, function(key, mensaje) {
                    app.notificacion('error', 'Ha ocurrido un error.' + mensaje);
                });
                return false;
            })
        }
    });

}

function setDataSelect(url, nombreSelect, itemSelected) {

    $.ajax({
        url: url,
        type: 'GET',
        dataType: "json",
        success: function(response) {
            $("#" + nombreSelect + " option").each(function() {
                $(this).remove();
            });
            $.each(response, function(index, value) {
                $('#' + nombreSelect).append("<option " + (value.id == itemSelected ? "selected" : "") + " value=" + value.id + "> " + value.titulo + " </option>");
                //ternario: verifica cual es el seleccionado y establece attributo selectd. ps: roberto's help. by @erick
            });
        },
        error: function(error) {
            var errors = error.responseJSON.errors;
            $.each(errors, function(key, val) {
                $.each(val, function(key, mensaje) {
                    app.notificacion('error', 'Ha ocurrido un error.' + mensaje);
                });
                return false;
            })
        }
    });

}

function setDataPreguntas(url = '', idSeccion = 0, idSector = 0, divNombre = '', pagina = 1, load = true) {
    if ($('#preguntas_seccion_' + divNombre).html() && load) {
        return;
    }
    LoadingAlert();
    var token = $('input[name=_token]').val();
    const _data = {
        _seccion: idSeccion,
        _sector: idSector,
        _pagina: pagina,
        _token: token
    };

    $.ajax({
        url: url,
        type: 'POST',
        data: _data,
        async: true,
        success: function(response) {
            $('#preguntas_seccion_' + divNombre).html(response);
            Alerts.close();
        },
        error: function(error) {
            Alerts.close();
            var errors = error.responseJSON.errors;
            $.each(errors, function(key, val) {
                $.each(val, function(key, mensaje) {
                    app.notificacion('error', 'Ha ocurrido un error.' + mensaje);
                });
                return false;
            })
        }
    });
}

function LoadingAlert() {
    Alerts.fire({
        type: 'info',
        html: '<div class="spinner-border text-warning col-12" role="status"> <i class="fas fa-spinner"></i></div> <span class="col-12 text-center">Cargando</span>',
        allowOutsideClick: false,
        showConfirmButton: false,
        width: 160,
        padding: '0'
    });
}

function LoadingAlertVuc() {
    Alerts.fire({
        type: 'info',
        html: '<div class="spinner-border text-warning col-12" role="status"> <i class="fas fa-spinner"></i></div> <span class="col-12 text-center">Obteniendo datos...</span>',
        allowOutsideClick: false,
        showConfirmButton: false,
        width: 160,
        padding: '0'
    });
}

function SendInfoForm(url, IdForm, reload, showAlert = true, redirect = false) {

    if (ValidarForm(IdForm)) { return; }
    var form = $(IdForm).serialize();
    SendAjax(url, form, reload, showAlert, redirect);
}


function SendAjax(url, data, reload, showAlert = true, redirect = false) {
    if (showAlert) LoadingAlert();
    $.ajax({
        url: url,
        type: 'POST',
        data: data,
        async: true,
        success: function(response) {
            if (redirect) {
                window.location.href = response;
                return;
            }

            if (reload == 1) {
                location.reload();
            } else {
                if (showAlert) app.notificacion('success', 'El proceso se realizo correctamente');
            }
        },
        error: function() {
            app.notificacion('error', 'Ha ocurrido un error.');
        }
    });
}

function SetDataPermisos(url, divReplace, ...parametros) {
    if ($('#' + divReplace).html()) { return; }
    AppendDataRequest(url, 'POST', '', '#' + divReplace, 1, ...parametros);
}

function AppendDataRequest(url, type, form, itemadd, tipoItem, ...parameters) {

    if (parameters.length > 0 && parameters[0].includes('NeedAsk/#')) {
        let info = parameters[0].split('/');
        AlertConfirmacion(info[1])
            .then(response => {
                if (response) {
                    appendDataR(url, type, form, itemadd, tipoItem, ...parameters);
                }
            });
    } else {
        appendDataR(url, type, form, itemadd, tipoItem, ...parameters);
    }
}

function appendDataR(url, type, form, itemadd, tipoItem, ...parameters) {

    LoadingAlert();
    let _data;
    if (form != '') {
        if (ValidarForm("#" + form)) { return; }
        _data = $("#" + form).serialize();
    } else if (type != 'get') {
        _data = GetDataSend(parameters);
    }

    $.ajax({
        url: url,
        type: type,
        data: _data,
        success: function(response) {
            switch (tipoItem) {
                case 0:
                    $(itemadd).append(response);
                    break;
                case 1:
                    $(itemadd).html(response);
                    break;
                case 2:
                    $("#" + itemadd).replaceWith(response);
                    break;
                case 3:
                    location.reload();
                    return;
                case 4:
                    window.location.href = response;
                    return;
            }
            Alerts.close();
        },
        error: function(response) {
            let r = jQuery.parseJSON(response.responseText);
            if (r.message.includes('^')) {
                app.notificacion('error', r.message.replace('^', ''));
            } else {
                app.notificacion('error', 'Ha ocurrido un error.');
            }
        }
    });
}

function consumirVuc() {
    LoadingAlertVuc();
    var url = 'https://ztvk65syzi5flkg5xe7xct5wti0rlcmb.lambda-url.us-west-2.on.aws/';
    var http = new XMLHttpRequest();
    http.open("GET", url);
    http.send();

    http.onreadystatechange = function() {
            Alerts.close();
            ShowAlert("Respuesta DTC", "Proyectos obtenidos correctamente!" , 'success', showButton = true);
            location.reload();
    }

}


function GetDataSend(parameters, IdForm = '') {

    if (IdForm) {
        var Form = $(IdForm)[0];
        return new FormData(Form);
    }


    var _token = $('input[name=_token]').val();
    var _data = { _token };

    for (let i = 0; i < parameters.length; i++) {

        let item = parameters[i].split("/");

        switch (item[1]) {
            case "label":
                arrayLabels.push(item[0]);
                break;
            case "getValue":
                _data[item[0]] = $("#" + item[0]).val();
                break;
            default:
                _data[item[0]] = item[1];
                break;
        }
    }
    return _data;
}

function AlertConfirmacion(TextAlert) {
    return new Promise((resolve, reject) => {
        let Titulo = $(TextAlert).text();

        Alerts.fire({
            text: Titulo,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancelar',
            allowOutsideClick: false,
            confirmButtonText: 'Aceptar',
        }).then((result) => {
            resolve(result.isConfirmed);
        });
    });
}

function ValidarForm(form) {

    let newform = $(form)[0];

    if (form && !newform.checkValidity()) {

        newform.classList.add('was-validated');
        ShowAlert('Error', 'Uno o mas campos se han ingresado incorrectamente', 'error', false)
        return true;
    }
    return false;
}


$(document).ready(function() {

    var tabla = $('#data-table');
    $('#nuevo').on('click', function(event) {
        event.preventDefault();
        const data = {
            _token: $('input[name=_token]').val()
        };
        ajaxRequest($(this).attr('href'), data, 'crear', 1);
    });

    $('#data-table').on('click', '.editar', function(event) {
        event.preventDefault();
        const data = {
            _method: 'PUT',
            _token: $('input[name=_token]').val()
        };

        ajaxRequest($(this).attr('href'), data, 'editar', 1);
    });

    $('#data-table').on('click', '.mostrar', function(event) {
        event.preventDefault();
        const data = {
            _method: 'GET',
            _token: $('input[name=_token]').val()
        };
        ajaxRequest($(this).attr('href'), data, 'mostrar', 1);
    });

    $('#buscador').on('submit', '.buscar', function(event) {
        event.preventDefault();
        const form = $(this);
        const data = {
            _method: 'GET',
            _token: $('input[name=_token]').val(),
            buscar: form.serializeArray()[0].value
        };

        ajaxRequest(form.attr('action'), data, 'buscar', 1);
    });

    $('#buscadorptar').on('submit', '.buscarptar', function(event) {
        event.preventDefault();
        const form = $(this);
        const data = {
            _method: 'GET',
            _token: $('input[name=_token]').val(),
            buscar: form.serializeArray()[0].value
        };

        ajaxRequest(form.attr('action'), data, 'buscarptar', 1);
    });


    $('#buscadorProgramacion').on('submit', '.buscarProgramacion', function(event) {
        event.preventDefault();
        const form = $(this);
        const data = {
            _method: 'GET',
            _token: $('input[name=_token]').val(),
            buscar: form.serializeArray()[0].value
        };

        ajaxRequest(form.attr('action'), data, 'buscarProgramacion', 1);
    });

    $('#filtrador').on('submit', '.filtrar', function(event) {
        event.preventDefault();
        const form = $(this);
        const data = {
            _method: 'GET',
            _token: $('input[name=_token]').val(),
            filtrar: form.serializeArray()[0].value
        };
        ajaxRequest(form.attr('action'), data, 'filtrar');
    });

    if ($("#detalle").length != 0) {
        $('#data-table').on('submit', '.detalle', function(event) {
            event.preventDefault();
            const form = $(this);
        });
    }


    if ($("#buscadorProgramacion").length != 0) {
        $('#data-table-programacion').on('submit', '.buscadorProgramacion', function(event) {
            event.preventDefault();
            const form = $(this);
        });
    }

    if ($("#aprobar").length != 0) {
        $('#data-table').on('submit', '.aprobar', function(event) {
            event.preventDefault();
            const form = $(this);
            Alerts.fire({
                title: '¿ Seguro desea aprobar el titular ?',
                text: 'Confirmar acción',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Aprobar',
            }).then((result) => {
                if (result.isConfirmed) {
                    ajaxRequest(form.attr('action'), form.serialize(), 'aprobar', 1);
                }
            });
        });
    }

    if ($("#rechazar").length != 0) {
        $('#data-table').on('submit', '.rechazar', function(event) {
            event.preventDefault();
            const form = $(this);
            Alerts.fire({
                title: '¿ Seguro desea rechazar el titular ?',
                text: 'Motivo del rechazo',
                html: `<h2 style="color:rgb(221, 51, 51);">Motivo del rechazo</h2><textarea id="motivo" class="swal2-input" placeholder="Digite el motivo del rechazo..."></textarea>`,
                icon: 'warning',
                inputAttributes: {
                    autocapitalize: 'off'
                },
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Rechazar',
                preConfirm: () => {
                    const motivo = Alerts.getPopup().querySelector('#motivo').value
                    return { motivo: motivo }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const data = {
                        _method: 'PUT',
                        _token: $('input[name=_token]').val(),
                        motivo: result.value.motivo

                    };
                    ajaxRequest(form.attr('action'), data, 'rechazar', 1);
                }
            });
        });
    }

    //Eliminar registro.
    $('#data-table').on('submit', '.eliminar', function(event) {
        event.preventDefault();
        const form = $(this);
        Alerts.fire({
            title: '¿ Seguro desea eliminar este registro ?',
            text: 'Confirmar acción',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancelar',
            confirmButtonText: 'Aceptar',
        }).then((result) => {
            if (result.isConfirmed) {
                ajaxRequest(form.attr('action'), form.serialize(), 'eliminar', 1);
                //Alerts.fire('Eliminado!', 'El registro ha sido eliminado.', 'success');
            }
        });
    });

    $('#modal-principal').on('submit', '#form-general', function(event) {
        event.preventDefault();
        const form = $(this);

        if (!form[0].checkValidity()) {
            form[0].classList.add('was-validated');
            app.notificacion('error', 'Uno o mas campos se han ingresado incorrectamente');
            return;
        }

        ajaxRequest(form.attr('action'), form.serialize(), form.attr('tipo_action'), 1);
    });

    function ajaxRequest(url, data, accion, conf = 0) {

        tipo = (conf == 0) ? data : 'POST';
        data = (conf == 1) ? data : '';
        $.ajax({
            url: url,
            type: tipo,
            data: data,
            success: function(response) {
                if (accion == 'crear' || accion == 'editar' || accion == 'mostrar') {
                    $('#modal-principal .modal-body').html(response);
                    //app.validacionGenerica('form-general');
                    $('#modal-principal').modal('show');
                } else if (accion == 'guardar' || accion == 'actualizar') {
                    let t_accion = (accion == 'guardar') ? 'guardado' : 'actualizado';
                    tablaData(response);
                    app.notificacion('success', 'El registro se ha ' + t_accion);
                } else if (accion == 'eliminar') {
                    if (response.mensaje == 'ok') {
                        //$(this).closest("tr").remove();
                        const data = {
                            _method: 'GET',
                            _token: $('input[name=_token]').val()
                        };
                        ajaxRequest(window.location + '/refrescar', data, 'refrescar');
                        app.notificacion('success', 'El registro se ha eliminado');
                    } else {
                        app.notificacion('error', 'El registro no se elimino');
                    }
                } else if (accion == 'refrescar') {
                    tablaData(response);
                } else if (accion == 'detalle') {

                } else if (accion == 'aprobar') {
                    if (response.mensaje == 'ok') {
                        $('.estado_titular').empty();
                        $('.estado_titular').append("<div class='col-auto ms-auto'><h3><span class='badge bg-success'>Aprobado</span></h3></div>");
                        app.notificacion('success', 'El titular ha sido aprobado!.');
                    } else {
                        app.notificacion('error', 'El titular no se aprobo!.');
                    }
                } else if (accion == 'rechazar') {
                    if (response.mensaje == 'ok') {
                        $('.estado_titular').empty();
                        $('.estado_titular').append("<div class='col-auto ms-auto'><h3><span class='badge bg-danger'>Rechazado</span></h3></div>");
                        app.notificacion('success', 'El titular ha sido rechazado!.');
                    } else {
                        app.notificacion('error', 'El titular no se aprobo!.');
                    }
                } else if (accion == 'buscar') {
                    tablaData(response, 0);
                }
            },
            error: function(error) {
                var errors = error.responseJSON.errors;
                $.each(errors, function(key, val) {
                    $.each(val, function(key, mensaje) {
                        app.notificacion('error', 'Ha ocurrido un error.' + mensaje);
                    });
                    return false;
                })
            }
        });
    }

    function tablaData(response, modal = 1) {
        $('#data-table tbody').empty();
        $('#data-table tbody').append(response);
        if (modal == 1) {
            $('#modal-principal').modal('hide');
        }
    }

});
