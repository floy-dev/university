using System.ComponentModel.DataAnnotations;

namespace BoardGames.Models.Dto;

public class LoginViewDto
{
    [Required(ErrorMessage = "Укажите электронную почту")]
    [EmailAddress(ErrorMessage = "Укажите корректную электронную почту")]
    [StringLength(256, ErrorMessage = "Адрес слишком длинный")]
    public string Email { get; set; } = "";

    [Required(ErrorMessage = "Укажите пароль")]
    [StringLength(128, ErrorMessage = "Пароль слишком длинный")]
    [DataType(DataType.Password)]
    public string Password { get; set; } = "";

    public bool RememberMe { get; set; }
}
