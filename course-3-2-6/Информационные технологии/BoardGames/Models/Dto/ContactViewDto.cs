using System.ComponentModel.DataAnnotations;

namespace BoardGames.Models.Dto;

public class ContactViewDto
{
    [Required(ErrorMessage = "Представьтесь")]
    [StringLength(100, ErrorMessage = "Имя должно содержать не более 100 символов")]
    public string Name { get; set; } = "";

    [Required(ErrorMessage = "Укажите электронную почту")]
    [EmailAddress(ErrorMessage = "Укажите корректную электронную почту")]
    [StringLength(254, ErrorMessage = "Адрес слишком длинный")]
    public string Email { get; set; } = "";

    [Required(ErrorMessage = "Введите сообщение")]
    [StringLength(5000, ErrorMessage = "Сообщение должно содержать не более 5000 символов")]
    public string Message { get; set; } = "";
}
