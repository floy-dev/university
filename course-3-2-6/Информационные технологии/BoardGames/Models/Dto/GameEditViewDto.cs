using System.ComponentModel.DataAnnotations;

namespace BoardGames.Models.Dto;

public class GameEditViewDto : IValidatableObject
{
    public int Id { get; set; }

    [Required(ErrorMessage = "Укажите название игры")]
    [StringLength(100, ErrorMessage = "Название должно содержать не более 100 символов")]
    public string Title { get; set; } = "";

    [Required(ErrorMessage = "Выберите категорию")]
    public string Category { get; set; } = "";

    [Required(ErrorMessage = "Добавьте описание игры")]
    [StringLength(1000, ErrorMessage = "Описание должно содержать не более 1000 символов")]
    public string Description { get; set; } = "";

    [Required(ErrorMessage = "Укажите минимум игроков")]
    [Range(1, 100, ErrorMessage = "Количество игроков должно быть от 1 до 100")]
    public int? MinPlayers { get; set; }

    [Required(ErrorMessage = "Укажите максимум игроков")]
    [Range(1, 100, ErrorMessage = "Количество игроков должно быть от 1 до 100")]
    public int? MaxPlayers { get; set; }

    [Required(ErrorMessage = "Укажите минимальную продолжительность")]
    [Range(1, 1440, ErrorMessage = "Продолжительность должна быть от 1 до 1440 минут")]
    public int? MinMinutes { get; set; }

    [Required(ErrorMessage = "Укажите максимальную продолжительность")]
    [Range(1, 1440, ErrorMessage = "Продолжительность должна быть от 1 до 1440 минут")]
    public int? MaxMinutes { get; set; }

    public IFormFile? Image { get; set; }

    public IEnumerable<ValidationResult> Validate(ValidationContext validationContext)
    {
        if (Category is not ("Стратегия" or "Для семьи" or "Для компании"))
        {
            yield return new ValidationResult("Выберите категорию из списка", ["Category"]);
        }
        if (MinPlayers > MaxPlayers)
        {
            yield return new ValidationResult("Максимум игроков не может быть меньше минимума", ["MaxPlayers"]);
        }
        if (MinMinutes > MaxMinutes)
        {
            yield return new ValidationResult("Максимальная продолжительность не может быть меньше минимальной", ["MaxMinutes"]);
        }
    }
}
